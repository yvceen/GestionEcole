"use client";
import React from "react";
import guidePdf from "@/assets/guide-inscription-achbal-ryad-final.pdf";
import brochurePdf from "@/assets/brochure-achbal-ryad.pdf";

// ⚠️ بدّل الفيديو هنا حسب الاسم والمسار
import heroVideo from "@/assets/hero-video.mp4";

const Hero = () => {
  const whatsappMessage = encodeURIComponent(
    "Bonjour, je souhaite prendre rendez-vous pour une visite au Groupe Scolaire Achbal Ryad."
  );

  return (
    <section className="bg-white pt-24 md:pt-28 pb-10 md:pb-16">
      <div className="max-w-6xl mx-auto px-4 md:px-8 flex flex-col items-center text-center gap-8">

        {/* 🎥 VIDEO */}
        <div className="w-full max-w-3xl rounded-[32px] overflow-hidden shadow-xl bg-slate-200 aspect-video">
          <video
            className="w-full h-full object-cover"
            autoPlay
            loop
            muted
            playsInline
          >
            <source src={heroVideo} type="video/mp4" />
            Votre navigateur ne supporte pas la vidéo.
          </video>
        </div>

        {/* 🏫 TITLE */}
        <div className="space-y-2">
          <h1 className="text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight drop-shadow-sm">
            Groupe Scolaire{" "}
            <span className="bg-gradient-to-r from-sky-300 to-sky-600 bg-clip-text text-transparent">
              Achbal
            </span>{" "}
            <span className="bg-gradient-to-r from-pink-300 to-pink-600 bg-clip-text text-transparent">
              Ryad
            </span>
          </h1>

          <p className="text-base md:text-lg text-slate-600 max-w-2xl mx-auto">
            Une école moderne à Titt Mellil – Excellence, encadrement attentif
            et éducation centrée sur la réussite de chaque élève.
          </p>
        </div>

        {/* CTA BUTTONS */}
        <div className="flex flex-wrap justify-center gap-4 mt-3">
          {/* WhatsApp */}
          <a
            href={`https://wa.me/212707649491?text=${whatsappMessage}`}
            target="_blank"
            rel="noopener noreferrer"
            className="rounded-full bg-slate-900 text-white px-6 py-2.5 text-sm md:text-base font-semibold shadow-md hover:-translate-y-0.5 hover:shadow-lg transition"
          >
            Demander une visite
          </a>

          {/* Brochure */}
          <a
            href={brochurePdf}
            target="_blank"
            rel="noopener noreferrer"
            download="brochure-achbal-ryad.pdf"
            className="rounded-full border border-slate-300 text-slate-800 px-6 py-2.5 text-sm md:text-base font-medium hover:bg-slate-100 transition"
          >
            Télécharger la brochure
          </a>

          {/* Guide d'inscription */}
          <a
            href={guidePdf}
            target="_blank"
            rel="noopener noreferrer"
            download="guide-inscription-achbal-ryad.pdf"
            className="rounded-full border border-slate-300 text-slate-800 px-6 py-2.5 text-sm md:text-base font-medium hover:bg-slate-100 transition"
          >
            Guide d&apos;inscription
          </a>
        </div>

        <p className="text-xs md:text-sm text-slate-400 mt-2">
          🎥 Vidéo de présentation – Un aperçu de la vie au sein de notre établissement.
        </p>
      </div>
    </section>
  );
};

export default Hero;
