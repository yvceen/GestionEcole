import React, { useEffect, useState } from "react";
import { AnimatePresence, motion } from "framer-motion";
import { ArrowRight, MessageCircleMore, School, X } from "lucide-react";
import { Link } from "react-router-dom";

const STORAGE_KEY = "gsar_admissions_popup_seen_2025_2026";

const AdmissionsWelcomeModal = () => {
  const [open, setOpen] = useState(false);

  useEffect(() => {
    const showModal = () => {
      const timer = window.setTimeout(() => setOpen(true), 1100);
      return () => window.clearTimeout(timer);
    };

    try {
      const seen = localStorage.getItem(STORAGE_KEY);
      if (!seen) {
        return showModal();
      }
    } catch {
      return showModal();
    }
  }, []);

  const handleClose = () => {
    setOpen(false);
    try {
      localStorage.setItem(STORAGE_KEY, "1");
    } catch {
      // ignore storage errors
    }
  };

  return (
    <AnimatePresence>
      {open && (
        <motion.div
          className="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/45 px-4 py-6 backdrop-blur-sm"
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          exit={{ opacity: 0 }}
          transition={{ duration: 0.25, ease: "easeOut" }}
        >
          <motion.div
            initial={{ opacity: 0, y: 20, scale: 0.96 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            exit={{ opacity: 0, y: 20, scale: 0.97 }}
            transition={{ duration: 0.35, ease: [0.16, 1, 0.3, 1] }}
            className="relative w-full max-w-2xl overflow-hidden rounded-[2rem] border border-white/60 bg-white shadow-[0_28px_80px_rgba(15,23,42,0.22)]"
          >
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(96,165,250,0.18),transparent_32%),radial-gradient(circle_at_bottom_left,rgba(245,158,11,0.12),transparent_30%)]" />
            <div className="relative grid gap-6 p-6 md:grid-cols-[1.1fr,0.9fr] md:p-8">
              <div>
                <div className="mb-4 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-blue-700">
                  <span className="inline-flex h-2 w-2 rounded-full bg-amber-500 animate-pulse" />
                  Places limitées
                </div>

                <div className="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-600 to-blue-800 text-white shadow-lg shadow-sky-200/70">
                  <School className="h-7 w-7" />
                </div>

                <h2 className="text-2xl md:text-3xl font-bold tracking-tight text-slate-900">
                  Inscription & réinscription 2025/2026 ouvertes !
                </h2>

                <p className="mt-3 text-sm md:text-base leading-relaxed text-slate-600">
                  Rejoignez une école d&apos;excellence et offrez à votre enfant un avenir prometteur.
                </p>

                <p className="mt-3 text-sm leading-relaxed text-slate-500">
                  Places limitées - Contactez-nous dès aujourd&apos;hui pour plus d&apos;informations.
                </p>

                <div className="mt-6 flex flex-col gap-3 sm:flex-row">
                  <Link
                    to="/contact"
                    onClick={handleClose}
                    className="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sky-600 to-blue-800 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-sky-200/70 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg"
                  >
                    S&apos;inscrire maintenant
                    <ArrowRight className="h-4 w-4" />
                  </Link>

                  <Link
                    to="/infos-pratiques"
                    onClick={handleClose}
                    className="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition-colors duration-300 hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700"
                  >
                    Demander des informations
                  </Link>
                </div>
              </div>

              <div className="flex flex-col justify-between rounded-[1.5rem] bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 p-5 text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <div>
                  <p className="text-xs font-semibold uppercase tracking-[0.26em] text-blue-100/75">
                    Rentree 2025/2026
                  </p>
                  <h3 className="mt-3 text-xl font-semibold">
                    Admissions prioritaires pour les familles qui réservent tôt.
                  </h3>
                  <p className="mt-3 text-sm leading-relaxed text-slate-300">
                    Un accompagnement personnalisé, un cadre exigeant et une équipe attentive à chaque parcours.
                  </p>
                </div>

                <div className="mt-6 flex flex-col gap-3">
                  <a
                    href="https://wa.me/212707649491?text=Bonjour%2C%20je%20souhaite%20des%20informations%20sur%20l'inscription%20et%20la%20re-inscription%202025%2F2026."
                    target="_blank"
                    rel="noopener noreferrer"
                    onClick={handleClose}
                    className="inline-flex items-center justify-center gap-2 rounded-full bg-white/10 px-4 py-3 text-sm font-semibold text-white backdrop-blur-sm transition-all duration-300 hover:bg-white/15"
                  >
                    <MessageCircleMore className="h-4 w-4" />
                    WhatsApp
                  </a>

                  <div className="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-xs leading-relaxed text-slate-300">
                    Excellence académique, encadrement de proximité et places limitées par niveau.
                  </div>
                </div>
              </div>
            </div>

            <button
              type="button"
              onClick={handleClose}
              className="absolute right-4 top-4 inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white/90 text-slate-500 shadow-sm transition-colors hover:text-slate-900"
              aria-label="Fermer"
            >
              <X className="h-4 w-4" />
            </button>
          </motion.div>
        </motion.div>
      )}
    </AnimatePresence>
  );
};

export default AdmissionsWelcomeModal;
