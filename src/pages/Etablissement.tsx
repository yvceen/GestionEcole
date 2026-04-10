import React from "react";
import Layout from "../components/layout/Layout";
import {
  Building,
  School,
  Activity,
  MapPin,
  Users,
  Shield,
  Sparkles,
  BookOpen,
} from "lucide-react";
import { motion } from "framer-motion";

const Etablissement = () => {
  return (
    <Layout>
      <div className="pt-24 md:pt-28 bg-slate-50 pb-16">
        {/* HERO SPÉCIFIQUE À L'ÉTABLISSEMENT */}
        <section className="bg-gradient-to-r from-slate-100 via-pink-50 to-sky-100 border-b border-white/60">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8 py-12 md:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[3fr,2fr] gap-10 items-center">
              {/* Texte */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.6 }}
              >
                <p className="text-xs uppercase tracking-[0.3em] text-slate-500 mb-3">
                  L&apos;ÉTABLISSEMENT
                </p>
                <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">
                  Un campus scolaire pensé pour grandir
                </h1>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-4">
                  Le Groupe Scolaire Achbal Ryad rassemble sur un même campus
                  les cycles Maternelle, Primaire, Collège et Lycée dans un
                  environnement moderne, sécurisé et chaleureux.
                </p>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed">
                  Nos espaces, notre organisation et notre pédagogie sont
                  conçus pour accompagner chaque élève dans son parcours, de ses
                  premiers pas à l&apos;école jusqu&apos;à la préparation au
                  baccalauréat.
                </p>
              </motion.div>

              {/* Carte “Campus” liée مباشرة à l’établissement */}
              <motion.div
                initial={{ opacity: 0, x: 25 }}
                animate={{ opacity: 1, x: 0 }}
                transition={{ duration: 0.6 }}
                className="relative"
              >
                <div className="absolute -top-6 -right-8 h-20 w-20 rounded-full bg-pink-200/60 blur-2xl" />
                <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-sky-200/60 blur-3xl" />

                <div className="relative rounded-3xl bg-white/80 backdrop-blur-xl shadow-xl border border-white/70 p-6 md:p-7">
                  <div className="flex items-center gap-3 mb-4">
                    <div className="h-12 w-12 rounded-2xl bg-slate-900 flex items-center justify-center">
                      <Building className="h-7 w-7 text-white" />
                    </div>
                    <div>
                      <p className="text-xs uppercase tracking-[0.2em] text-slate-500">
                        Campus Achbal Ryad
                      </p>
                      <p className="text-sm font-semibold text-slate-900">
                        Casablanca • Quartier Ryad
                      </p>
                    </div>
                  </div>

                  <div className="flex items-start gap-2 text-sm text-slate-700 mb-4">
                    <MapPin className="h-4 w-4 text-pink-500 mt-[3px]" />
                    <p>GGHH+57, Titt Mellilen Casablanca</p>
                  </div>

                  <div className="grid grid-cols-2 gap-3 text-xs md:text-sm">
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Cycles
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Maternelle → Lycée
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Effectif
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        +400 élèves
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Encadrement
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Équipe pédagogique qualifiée
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Langues
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Ar / Fr / En
                      </p>
                    </div>
                  </div>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* STRUCTURE PÉDAGOGIQUE – DESIGN LI KAYهضر علـ cycles */}
        <section className="py-14 md:py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900 font-serif text-center mb-3">
              Une structure pédagogique complète
            </h2>
            <p className="text-sm md:text-base text-slate-600 text-center max-w-2xl mx-auto mb-10">
              L&apos;établissement est organisé en quatre cycles complémentaires,
              chacun avec une approche pédagogique adaptée à l&apos;âge et aux
              besoins des élèves.
            </p>

            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
              {[
                {
                  title: "Maternelle",
                  desc: "Éveil, motricité, langage et premières découvertes.",
                  color: "from-emerald-400/90 to-teal-400/90",
                },
                {
                  title: "Primaire",
                  desc: "Maîtrise des fondamentaux et goût pour l’apprentissage.",
                  color: "from-sky-400/90 to-indigo-400/90",
                },
                {
                  title: "Collège",
                  desc: "Structuration des savoirs et accompagnement personnalisé.",
                  color: "from-violet-400/90 to-fuchsia-400/90",
                },
                {
                  title: "Lycée",
                  desc: "Préparation au baccalauréat et aux études supérieures.",
                  color: "from-amber-400/90 to-rose-400/90",
                },
              ].map((item) => (
                <div
                  key={item.title}
                  className={`rounded-2xl bg-gradient-to-br ${item.color} text-white p-4 shadow-md flex flex-col justify-between`}
                >
                  <div>
                    <h3 className="text-lg font-semibold mb-2">
                      {item.title}
                    </h3>
                    <p className="text-xs md:text-sm text-slate-50/90">
                      {item.desc}
                    </p>
                  </div>
                  <div className="mt-3 text-[11px] uppercase tracking-[0.2em] text-slate-50/80">
                    Parcours Achbal Ryad
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* MISSION & VISION – كاتبقى مرتبطة بـ identité de l’établissement */}
        <section className="py-14 md:py-16 bg-slate-50">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-12 items-stretch">
              {/* Mission */}
              <motion.div
                initial={{ opacity: 0, x: -20 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="rounded-3xl bg-white shadow-md border border-slate-100 p-6 md:p-8"
              >
                <h2 className="text-2xl md:text-3xl font-bold text-slate-900 font-serif">
                  Notre Mission
                </h2>
                <p className="text-sm md:text-base text-slate-600 mt-5 leading-relaxed">
                  Former des citoyens accomplis, responsables et ouverts sur le
                  monde, capables de réussir leurs études supérieures et de
                  contribuer positivement à la société.
                </p>
                <p className="text-sm md:text-base text-slate-600 mt-4 leading-relaxed">
                  Nous mettons l’accent sur une éducation globale qui développe
                  l’intellect, le caractère, la créativité et les compétences
                  sociales de chaque élève.
                </p>
              </motion.div>

              {/* Vision + valeurs visuelles */}
              <motion.div
                initial={{ opacity: 0, x: 20 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white shadow-xl p-6 md:p-8"
              >
                <h2 className="text-2xl md:text-3xl font-bold mb-5 font-serif">
                  Notre Vision & nos valeurs
                </h2>
                <p className="text-sm md:text-base text-slate-200 leading-relaxed mb-5">
                  Devenir un établissement de référence, reconnu pour son
                  excellence académique, son innovation pédagogique et un
                  accompagnement humain de qualité.
                </p>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                  <div className="flex gap-3 items-start">
                    <div className="h-9 w-9 rounded-xl bg-white/10 flex items-center justify-center">
                      <Shield className="h-5 w-5 text-emerald-300" />
                    </div>
                    <div>
                      <p className="font-semibold text-white">Excellence</p>
                      <p className="text-xs text-slate-200/80">
                        Exigence, rigueur et accompagnement vers la réussite.
                      </p>
                    </div>
                  </div>
                  <div className="flex gap-3 items-start">
                    <div className="h-9 w-9 rounded-xl bg-white/10 flex items-center justify-center">
                      <Users className="h-5 w-5 text-sky-300" />
                    </div>
                    <div>
                      <p className="font-semibold text-white">Bienveillance</p>
                      <p className="text-xs text-slate-200/80">
                        Climat serein, écoute et respect de chaque élève.
                      </p>
                    </div>
                  </div>
                  <div className="flex gap-3 items-start">
                    <div className="h-9 w-9 rounded-xl bg-white/10 flex items-center justify-center">
                      <Sparkles className="h-5 w-5 text-pink-300" />
                    </div>
                    <div>
                      <p className="font-semibold text-white">Créativité</p>
                      <p className="text-xs text-slate-200/80">
                        Développement de l’imagination et de l’initiative.
                      </p>
                    </div>
                  </div>
                  <div className="flex gap-3 items-start">
                    <div className="h-9 w-9 rounded-xl bg-white/10 flex items-center justify-center">
                      <BookOpen className="h-5 w-5 text-amber-300" />
                    </div>
                    <div>
                      <p className="font-semibold text-white">Ouverture</p>
                      <p className="text-xs text-slate-200/80">
                        Langues, culture, numérique et esprit critique.
                      </p>
                    </div>
                  </div>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* NOTRE INFRASTRUCTURE – مرتبط بالبنايات و الفضاءات */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900 font-serif text-center mb-3">
              Un campus adapté à chaque âge
            </h2>
            <p className="text-sm md:text-base text-slate-600 text-center max-w-2xl mx-auto mb-10">
              Les espaces sont pensés pour répondre aux besoins pédagogiques,
              physiques et émotionnels des élèves à chaque étape de leur
              scolarité.
            </p>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {/* Bâtiments */}
              <div className="rounded-3xl overflow-hidden shadow-md border border-slate-100 bg-slate-900/95 text-white">
                <div className="h-40">
                  <img
                    src="/imgs/ecolebat2.jpg"
                    alt="Bâtiments modernes"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="p-5">
                  <div className="flex items-center gap-2 mb-2">
                    <Building className="h-5 w-5 text-emerald-300" />
                    <h3 className="text-lg font-semibold">Bâtiments modernes</h3>
                  </div>
                  <p className="text-sm text-slate-200 leading-relaxed">
                    Des salles lumineuses, des espaces communs accueillants et
                    une architecture pensée pour le confort et la sécurité.
                  </p>
                </div>
              </div>

              {/* Espace Maternelle */}
              <div className="rounded-3xl overflow-hidden shadow-md border border-slate-100 bg-white">
                <div className="h-40">
                  <img
                    src="/imgs/maternbat3.jpg"
                    alt="Espace Maternelle"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="p-5">
                  <div className="flex items-center gap-2 mb-2">
                    <School className="h-5 w-5 text-pink-500" />
                    <h3 className="text-lg font-semibold text-slate-900">
                      Espace Maternelle
                    </h3>
                  </div>
                  <p className="text-sm text-slate-600 leading-relaxed">
                    Des salles colorées, sécurisées et adaptées aux tout-petits,
                    avec des coins jeux, lecture et motricité.
                  </p>
                </div>
              </div>

              {/* Salle info */}
              <div className="rounded-3xl overflow-hidden shadow-md border border-slate-100 bg-white">
                <div className="h-40">
                  <img
                    src="/imgs/salleinfo1.jpg"
                    alt="Salle d'informatique"
                    className="w-full h-full object-cover"
                  />
                </div>
                <div className="p-5">
                  <div className="flex items-center gap-2 mb-2">
                    <Activity className="h-5 w-5 text-sky-500" />
                    <h3 className="text-lg font-semibold text-slate-900">
                      Salle d&apos;informatique
                    </h3>
                  </div>
                  <p className="text-sm text-slate-600 leading-relaxed">
                    Un espace numérique équipé pour initier les élèves aux
                    outils digitaux et aux compétences du 21ᵉ siècle.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </Layout>
  );
};

export default Etablissement;
