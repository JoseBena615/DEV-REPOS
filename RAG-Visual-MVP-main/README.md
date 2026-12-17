# RAG Visual MVP — Inspector de Recuperación

Aplicación full-stack de **Retrieval-Augmented Generation (RAG)** con enfoque visual para ingerir documentación, inspeccionar fragmentos (`chunk_id`), visualizar puntuaciones de similitud (`score`) y consultar contexto relevante.

## Arquitectura

```text
[Next.js + TypeScript UI]  ──POST /ingest──▶  [FastAPI Backend]
   (localhost:3000)         ──POST /ask────▶   (127.0.0.1:8000)
                                                       │
                                                       ▼
                                          [Embeddings (MiniLM) /
                                           Respaldo Léxico (Counter)]
                                                       │
                                                       ▼
                                           [chunks_store.json]
```

- **Frontend (`frontend/`):** Next.js (App Router) y TypeScript con Tailwind CSS. Permite enviar documentos a `/ingest`, ejecutar consultas en `/ask`, ver el modo de *embedding* activo y revisar cada fragmento con su `chunk_id`, fuente, `score` y barra visual de similitud.
- **Backend (`backend/`):** FastAPI + Uvicorn. Divide el texto en fragmentos, asigna `chunk_id` incrementales, persiste en `backend/chunks_store.json` y calcula similitud coseno usando *embeddings* (`paraphrase-multilingual-MiniLM-L12-v2`) con respaldo automático a frecuencias léxicas (`Counter`).

## Cómo correrlo en local

### 1. Backend (FastAPI)

```powershell
cd backend
python -m uvicorn main:app --reload
```

- API disponible en `http://127.0.0.1:8000` (documentación interactiva en `http://127.0.0.1:8000/docs`).
- Si instalas `sentence-transformers` y `numpy`, se activa la búsqueda semántica; de lo contrario funciona con el respaldo léxico.

### 2. Frontend (Next.js)

Abre otra terminal:

```powershell
cd frontend
npm run dev
```

- Interfaz disponible en `http://localhost:3000`.
