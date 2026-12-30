"use client";

import { useState } from "react";

interface RetrievedChunk {
  source: string;
  chunk_id: number;
  score: number;
  content: string;
}

interface AskResponse {
  question: string;
  embedding_mode?: string;
  retrieved_context: RetrievedChunk[];
  draft_answer: string;
}

export default function Home() {
  // Estados para /ingest
  const [source, setSource] = useState("arquitectura_rag.md");
  const [text, setText] = useState("");
  const [ingestStatus, setIngestStatus] = useState<string | null>(null);
  const [loadingIngest, setLoadingIngest] = useState(false);

  // Estados para /ask y motor activo
  const [question, setQuestion] = useState("");
  const [result, setResult] = useState<AskResponse | null>(null);
  const [embeddingMode, setEmbeddingMode] = useState<string>("");
  const [loadingAsk, setLoadingAsk] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleIngest = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!text.trim()) return;
    setLoadingIngest(true);
    setError(null);

    try {
      const res = await fetch("http://localhost:8000/ingest", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ source, text, chunk_size: 300 }),
      });
      if (!res.ok) throw new Error(`Error HTTP: ${res.status}`);
      const data = await res.json();
      if (data.embedding_mode) setEmbeddingMode(data.embedding_mode);
      setIngestStatus(
        `Guardados ${data.ingested_chunks} chunks (Total en memoria: ${data.total_chunks})`
      );
      setText("");
    } catch (err) {
      setError(err instanceof Error ? err.message : "Error al ingestar documento");
    } finally {
      setLoadingIngest(false);
    }
  };

  const handleAsk = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!question.trim()) return;
    setLoadingAsk(true);
    setError(null);

    try {
      const res = await fetch("http://localhost:8000/ask", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ question, top_k: 3 }),
      });
      if (!res.ok) throw new Error(`Error HTTP: ${res.status}`);
      const data: AskResponse = await res.json();
      if (data.embedding_mode) setEmbeddingMode(data.embedding_mode);
      setResult(data);
    } catch (err) {
      setError(err instanceof Error ? err.message : "Error al consultar");
    } finally {
      setLoadingAsk(false);
    }
  };

  return (
    <main className="min-h-screen bg-slate-950 text-slate-100 p-8">
      <div className="max-w-5xl mx-auto space-y-8">
        <header className="border-b border-slate-800 pb-4 flex flex-wrap items-center justify-between gap-2">
          <div>
            <h1 className="text-2xl font-bold tracking-tight text-cyan-400">
              RAG Visual MVP — Inspector de Recuperación
            </h1>
            <p className="text-sm text-slate-400 mt-1">
              Ingesta documentación y visualiza qué fragmentos recupera el motor y su nivel de similitud.
            </p>
          </div>
          {embeddingMode && (
            <span className="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 font-mono text-xs text-cyan-300">
              Motor: {embeddingMode}
            </span>
          )}
        </header>

        {error && (
          <div className="bg-red-950/60 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
            {error} — Verifica que FastAPI esté corriendo en puerto 8000 con CORS habilitado.
          </div>
        )}

        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          {/* Panel 1: Ingesta */}
          <section className="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-4">
            <h2 className="text-lg font-semibold text-slate-200">1. Ingestar Contexto</h2>
            <form onSubmit={handleIngest} className="space-y-4">
              <div>
                <label className="block text-xs text-slate-400 mb-1">Nombre de la fuente</label>
                <input
                  type="text"
                  value={source}
                  onChange={(e) => setSource(e.target.value)}
                  className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-cyan-500"
                />
              </div>
              <div>
                <label className="block text-xs text-slate-400 mb-1">Texto o documentación</label>
                <textarea
                  rows={5}
                  value={text}
                  onChange={(e) => setText(e.target.value)}
                  placeholder="Pega aquí un README, notas técnicas o documentación..."
                  className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-cyan-500"
                />
              </div>
              <button
                type="submit"
                disabled={loadingIngest}
                className="w-full bg-cyan-600 hover:bg-cyan-500 disabled:opacity-50 text-white font-medium py-2 px-4 rounded-lg text-sm transition"
              >
                {loadingIngest ? "Procesando chunks..." : "Guardar en Base Vectorial"}
              </button>
            </form>
            {ingestStatus && (
              <p className="text-xs text-emerald-400 bg-emerald-950/40 border border-emerald-800/60 p-2.5 rounded-lg">
                {ingestStatus}
              </p>
            )}
          </section>

          {/* Panel 2: Consulta */}
          <section className="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-4">
            <h2 className="text-lg font-semibold text-slate-200">2. Consultar y Visualizar Chunks</h2>
            <form onSubmit={handleAsk} className="space-y-4">
              <div>
                <label className="block text-xs text-slate-400 mb-1">Pregunta sobre tus documentos</label>
                <input
                  type="text"
                  value={question}
                  onChange={(e) => setQuestion(e.target.value)}
                  placeholder="Ej. ¿Cómo funciona la arquitectura?"
                  className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-cyan-500"
                />
              </div>
              <button
                type="submit"
                disabled={loadingAsk}
                className="w-full bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white font-medium py-2 px-4 rounded-lg text-sm transition"
              >
                {loadingAsk ? "Buscando similitudes..." : "Ejecutar Consulta RAG"}
              </button>
            </form>

            {result && (
              <div className="space-y-4 pt-2">
                <div className="bg-slate-950 border border-slate-800 p-3.5 rounded-lg">
                  <span className="text-xs font-semibold uppercase tracking-wider text-indigo-400">
                    Respuesta Ensamblada
                  </span>
                  <p className="text-sm text-slate-300 mt-1">{result.draft_answer}</p>
                </div>

                <div className="space-y-2">
                  <span className="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Fragmentos Recuperados ({result.retrieved_context.length})
                  </span>
                  {result.retrieved_context.map((chunk) => {
                    const pct = Math.min(100, Math.max(0, Math.round(chunk.score * 100)));
                    return (
                      <div
                        key={`${chunk.source}-${chunk.chunk_id}`}
                        className="bg-slate-950 border border-slate-800 p-3 rounded-lg space-y-2"
                      >
                        <div className="flex flex-wrap justify-between items-center gap-2 text-xs">
                          <div className="flex items-center gap-2">
                            <span className="rounded border border-cyan-500/30 bg-cyan-500/15 px-2 py-0.5 font-mono font-semibold text-cyan-300">
                              Chunk #{chunk.chunk_id}
                            </span>
                            <span className="text-slate-300 font-mono">{chunk.source}</span>
                          </div>
                          <span className="bg-indigo-500/15 border border-indigo-500/30 text-indigo-300 px-2 py-0.5 rounded font-mono">
                            Score: {chunk.score.toFixed(3)} ({pct}%)
                          </span>
                        </div>

                        <div className="h-1.5 w-full overflow-hidden rounded-full bg-slate-800">
                          <div
                            className="h-full rounded-full bg-gradient-to-r from-cyan-400 to-indigo-400 transition-all"
                            style={{ width: `${pct}%` }}
                          />
                        </div>

                        <p className="text-xs text-slate-300 leading-relaxed">{chunk.content}</p>
                      </div>
                    );
                  })}
                </div>
              </div>
            )}
          </section>
        </div>
      </div>
    </main>
  );
}