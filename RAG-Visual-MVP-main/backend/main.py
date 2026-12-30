import json
import math
from collections import Counter
from pathlib import Path
from fastapi import FastAPI
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware

try:
    import numpy as np
    from sentence_transformers import SentenceTransformer

    _EMBED_MODEL = SentenceTransformer("paraphrase-multilingual-MiniLM-L12-v2")
    EMBEDDING_MODE = "semantic (MiniLM-L12-v2)"
except Exception:
    np = None
    _EMBED_MODEL = None
    EMBEDDING_MODE = "lexical-fallback (Counter)"

app = FastAPI(title="RAG Visual MVP")


app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://localhost:3000"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

STORE_PATH = Path(__file__).resolve().parent / "chunks_store.json"

def load_store() -> list[dict]:
    if not STORE_PATH.exists():
        return []
    try:
        return json.loads(STORE_PATH.read_text(encoding="utf-8"))
    except json.JSONDecodeError:
        return []


def save_store(items: list[dict]) -> None:
    STORE_PATH.write_text(json.dumps(items, ensure_ascii=False, indent=2), encoding="utf-8")



# Almacén en memoria para el núcleo del 20% (luego migramos a pgvector)

CHUNKS_DB: list[dict] = load_store()

@app.get("/")
def health_check():
    return {
        "status": "ok",
        "total_chunks": len(CHUNKS_DB),
        "embedding_mode": EMBEDDING_MODE,
    }

class IngestRequest(BaseModel):
    source: str
    text: str
    chunk_size: int = 300


class AskRequest(BaseModel):
    question: str
    top_k: int = 3


def split_text(text: str, size: int) -> list[str]:
    clean = " ".join(text.split())
    return [clean[i : i + size] for i in range(0, len(clean), size)]

def embed_text(text: str) -> list[float] | dict[str, int]:
    if _EMBED_MODEL is not None:
        vec = _EMBED_MODEL.encode(text, normalize_embeddings=True)
        return vec.tolist()
    tokens = [w.lower().strip(".,:;!?()[]{}\"'") for w in text.split()]
    return dict(Counter(t for t in tokens if len(t) > 2))

def cosine_similarity(vec_a, vec_b) -> float:
    #vectores semánticos densos (lista de floats)
    if isinstance(vec_a, list) and isinstance(vec_b, list) and np is not None:
        if not vec_a or not vec_b or len(vec_a) != len(vec_b):
            return 0.0
        a = np.array(vec_a, dtype=np.float32)
        b = np.array(vec_b, dtype=np.float32)
        denom = float(np.linalg.norm(a) * np.linalg.norm(b))
        return float(np.dot(a, b) / denom) if denom else 0.0

    #respaldo lexico (diccionario de frrecuencias)
    if isinstance(vec_a, dict) and isinstance(vec_b, dict):
        common = set(vec_a.keys()) & set(vec_b.keys())
        if not common:
            return 0.0
        dot = sum(vec_a[k] * vec_b[k] for k in common)
        norm_a = math.sqrt(sum(v * v for v in vec_a.values()))
        norm_b = math.sqrt(sum(v * v for v in vec_b.values()))
        return dot / (norm_a * norm_b) if norm_a and norm_b else 0.0
    return 0.0

def get_next_chunk_id(db: list[dict]) -> int:
    if not db:
        return 1
    max_id = max((item.get("chunk_id", 0) for item in db), default=0)
    return int(max_id) + 1

def text_to_vector(text: str) -> Counter:
    tokens = [w.lower().strip(".,:;!?()[]{}\"'") for w in text.split()]
    return Counter(t for t in tokens if len(t) > 2)


@app.post("/ingest")
def ingest_document(payload: IngestRequest):
    pieces = split_text(payload.text, payload.chunk_size)
    for piece in pieces:
        next_id = get_next_chunk_id(CHUNKS_DB)
        CHUNKS_DB.append({
            "chunk_id": next_id,
            "source": payload.source,
            "content": piece,
            "vector": embed_text(piece),
        })
        save_store(CHUNKS_DB)
    return {"status": "ok", "embedding_mode": EMBEDDING_MODE, "ingested_chunks": len(pieces), "total_chunks": len(CHUNKS_DB)}


@app.post("/ask")
def ask_question(payload: AskRequest):
    q_vec = embed_text(payload.question)
    scored = [
        (cosine_similarity(q_vec, item["vector"]), item)
        for item in CHUNKS_DB
    ]
    scored.sort(key=lambda x: x[0], reverse=True)
    top_matches = [
        {
            "source": item["source"],
            "chunk_id": item["chunk_id"],
            "score": round(score, 3),
            "content": item["content"],
        }
        for score, item in scored[: payload.top_k]
        if score > 0
    ]
    context_preview = " | ".join(m["content"] for m in top_matches) or "Sin coincidencias relevantes."
    return {
        "question": payload.question,
        "embedding_mode": EMBEDDING_MODE,
        "retrieved_context": top_matches,
        "draft_answer": f"Contexto recuperado para responder: {context_preview}",
    }