import React from "react";
import { Link } from "react-router-dom";
import { ArrowRight, BellRing } from "lucide-react";

const TopAdmissionsBanner = () => {
  return (
    <div className="border-b border-white/10 bg-gradient-to-r from-sky-700 via-blue-800 to-slate-900 text-white">
      <div className="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-2.5 md:flex-row md:items-center md:justify-between md:px-6">
        <div className="flex min-w-0 items-start gap-3 md:items-center">
          <div className="hidden h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/12 md:inline-flex">
            <BellRing className="h-4 w-4" />
          </div>

          <div className="min-w-0">
            <div className="flex flex-wrap items-center gap-2">
              <span className="inline-flex items-center rounded-full border border-amber-200/30 bg-amber-300/15 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-amber-100">
                <span className="mr-1.5 inline-flex h-1.5 w-1.5 rounded-full bg-amber-300 animate-pulse" />
                Places limitées
              </span>
              <p className="text-sm font-semibold md:text-[15px]">
                Inscription & réinscription 2025/2026 ouvertes
              </p>
            </div>

            <p className="mt-0.5 text-xs text-blue-100/85 md:text-sm">
              Places limitées - Réservez dès maintenant.
            </p>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <Link
            to="/contact"
            className="inline-flex items-center justify-center rounded-full bg-white px-4 py-2 text-xs font-semibold text-sky-800 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md"
          >
            S&apos;inscrire
          </Link>

          <Link
            to="/infos-pratiques"
            className="inline-flex items-center justify-center gap-1 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition-colors duration-300 hover:bg-white/15"
          >
            En savoir plus
            <ArrowRight className="h-3.5 w-3.5" />
          </Link>
        </div>
      </div>
    </div>
  );
};

export default TopAdmissionsBanner;
