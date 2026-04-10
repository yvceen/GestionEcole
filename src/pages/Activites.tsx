import React from "react";
import Layout from "../components/layout/Layout";
import { motion } from "framer-motion";
import { Sparkles, HeartHandshake, Trophy } from "lucide-react";

const activities = [
  {
    id: 1,
    title: "Club de Sciences",
    description:
      "Les élèves explorent le monde de la science à travers des expériences pratiques et des projets de recherche.",
    image: "/imgs/Science-Club-1024x681.png",
    available: false,
  },
  {
    id: 2,
    title: "Arts Plastiques",
    description:
      "Un espace où les élèves peuvent exprimer leur créativité à travers différentes techniques artistiques.",
    image: "/imgs/Arts Plastiques.png",
    facebookLink: "https://www.facebook.com/share/v/1Be4e4T6X8/",
  },
  {
    id: 3,
    title: "Sports Collectifs",
    description:
      "Football, basket-ball, volley-ball et plus encore pour développer l'esprit d'équipe et la condition physique.",
    image: "/imgs/Sport.jpg",
    available: false,
  },
  {
    id: 4,
    title: "Club de Lecture",
    description:
      "Pour les passionnés de livres qui veulent partager leurs découvertes littéraires et améliorer leurs compétences en lecture.",
    image: "/imgs/club-de-lecture.png",
    available: false,
  },
  {
    id: 5,
    title: "Le Club du Coran",
    description:
      "Le Club du Coran permet aux élèves d'apprendre et de mémoriser le Saint Coran dans une atmosphère respectueuse et sereine.",
    image: "/imgs/quran club.jpg",
    facebookLink: "https://www.facebook.com/share/p/12BPQG9tH2J/",
  },
  {
    id: 6,
    title: "Robotique",
    description:
      "Initiation à la programmation et à la robotique pour développer les compétences techniques et la pensée logique.",
    image: "/imgs/Robotique 2.jpg",
    available: false,
  },

  // 🆕 أنشطة جديدة باش نعمر الصفحة مزيان

  {
    id: 7,
    title: "Théâtre & Expression scénique",
    description:
      "Ateliers de théâtre pour développer la confiance en soi, la prise de parole et l'expression corporelle.",
    image: "/imgs/theatre-club.jpg",
    available: false,
  },
  {
    id: 8,
    title: "Club de Musique & Chant",
    description:
      "Découverte des instruments, apprentissage rythmique et chorale pour révéler les talents artistiques.",
    image: "/imgs/music-club.jpg",
    available: false,
  },
  {
    id: 9,
    title: "Club Multimédia & Vidéo",
    description:
      "Initiation au montage vidéo, à la photo et aux outils numériques pour raconter des histoires en images.",
    image: "/imgs/multimedia-club.jpg",
    available: false,
  },
  {
    id: 10,
    title: "Coding & Programmation",
    description:
      "Apprentissage des bases de la programmation et de la logique à travers des projets ludiques.",
    image: "/imgs/coding-club.jpg",
    available: false,
  },
  {
    id: 11,
    title: "Club d'Échecs",
    description:
      "Développer la concentration, la stratégie et la patience grâce au jeu d'échecs.",
    image: "/imgs/chess-club.jpg",
    available: false,
  },
  {
    id: 12,
    title: "Éco-Club & Développement durable",
    description:
      "Sensibilisation à l'environnement, jardin pédagogique et projets éco-responsables au sein de l'école.",
    image: "/imgs/eco-club.jpg",
    available: false,
  },
];

const Activites = () => {
  return (
    <Layout>
      <div className="pt-24 md:pt-28 bg-slate-50 pb-16">
        {/* HERO – activités */}
        <section className="bg-gradient-to-r from-slate-100 via-pink-50 to-sky-100 border-b border-white/60">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8 py-12 md:py-16">
            <div className="grid grid-cols-1 lg:grid-cols-[3fr,2fr] gap-10 items-center">
              {/* Texte */}
              <motion.div
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
              >
                <p className="text-xs uppercase tracking-[0.3em] text-slate-500 mb-3">
                  ACTIVITÉS PARASCOLAIRES
                </p>
                <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">
                  Des activités qui font grandir autrement
                </h1>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-4">
                  Au Groupe Scolaire Achbal Ryad, les activités parascolaires
                  font partie intégrante de notre projet éducatif. Elles
                  permettent aux élèves de découvrir leurs talents, de vivre des
                  expériences enrichissantes et de développer des compétences
                  essentielles pour leur avenir.
                </p>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed">
                  Clubs scientifiques, artistiques, sportifs, culturels et
                  spirituels : chaque élève trouve sa place et peut
                  s&apos;épanouir au-delà des salles de classe.
                </p>
              </motion.div>

              {/* Carte “Esprit des activités” */}
              <motion.div
                initial={{ opacity: 0, x: 25 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="relative"
              >
                <div className="absolute -top-6 -right-6 h-20 w-20 rounded-full bg-pink-200/60 blur-2xl" />
                <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-sky-200/60 blur-3xl" />

                <div className="relative rounded-3xl bg-white/80 backdrop-blur-xl shadow-xl border border-white/70 p-6 md:p-7">
                  <div className="flex items-center gap-3 mb-4">
                    <div className="h-12 w-12 rounded-2xl bg-slate-900 flex items-center justify-center">
                      <Sparkles className="h-7 w-7 text-white" />
                    </div>
                    <div>
                      <p className="text-xs uppercase tracking-[0.2em] text-slate-500">
                        Vie scolaire
                      </p>
                      <p className="text-sm font-semibold text-slate-900">
                        Clubs & ateliers Achbal Ryad
                      </p>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-3 text-xs md:text-sm mb-3">
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Clubs actifs
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        10+ clubs
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Domaines
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Sciences, arts, sport
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Objectif
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Épanouissement global
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Participation
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                      les élèves
                      </p>
                    </div>
                  </div>

                  <p className="text-xs md:text-sm text-slate-600 leading-relaxed">
                    Les clubs sont organisés après les cours ou certains jours
                    de la semaine, sous la supervision d&apos;une équipe
                    pédagogique engagée.
                  </p>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* INTRO – TALENTS & PASSIONS */}
        <section className="py-12 md:py-14 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <motion.div
              initial={{ opacity: 0, y: 15 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5 }}
              className="max-w-3xl mx-auto text-center"
            >
              <h2 className="text-2xl md:text-3xl font-bold mb-4 font-serif text-slate-900">
                Développer les talents et les passions
              </h2>
              <p className="text-sm md:text-base text-slate-600 leading-relaxed">
                Nos activités parascolaires permettent aux élèves d&apos;explorer
                leurs intérêts, de découvrir de nouvelles passions et de
                développer des compétences telles que la créativité, le
                leadership, le travail en équipe et la gestion du temps.
              </p>
            </motion.div>
          </div>
        </section>

        {/* CARTES DES ACTIVITÉS – design vivant */}
        <section className="py-12 bg-slate-50">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
              <div>
                <h2 className="text-xl md:text-2xl font-semibold text-slate-900">
                  Nos clubs & ateliers
                </h2>
                <p className="text-xs md:text-sm text-slate-500">
                  Une offre variée pour tous les profils d&apos;élèves.
                </p>
              </div>

              {/* Tags décoratifs (catégories) */}
              <div className="flex flex-wrap gap-2 text-xs">
                <span className="px-3 py-1 rounded-full bg-white shadow-sm border border-slate-100 text-slate-700">
                  Sciences
                </span>
                <span className="px-3 py-1 rounded-full bg-white shadow-sm border border-slate-100 text-slate-700">
                  Arts & créativité
                </span>
                <span className="px-3 py-1 rounded-full bg-white shadow-sm border border-slate-100 text-slate-700">
                  Sport & bien-être
                </span>
                <span className="px-3 py-1 rounded-full bg-white shadow-sm border border-slate-100 text-slate-700">
                  Foi & valeurs
                </span>
              </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
              {activities.map((activity) => (
                <motion.div
                  key={activity.id}
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  viewport={{ once: true }}
                  transition={{ duration: 0.4 }}
                  className="group rounded-3xl bg-white shadow-md border border-slate-100 overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-1 transition-transform duration-300"
                >
                  {/* Image */}
                  <div className="relative h-44 overflow-hidden">
                    <img
                      src={activity.image}
                      alt={activity.title}
                      className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />
                    <div className="absolute bottom-3 left-4">
                      <span className="inline-block text-[11px] uppercase tracking-[0.2em] text-white/80">
                        Activité
                      </span>
                      <h3 className="text-lg font-semibold text-white drop-shadow">
                        {activity.title}
                      </h3>
                    </div>
                  </div>

                  {/* Content */}
                  <div className="flex-1 p-5 flex flex-col justify-between">
                    <p className="text-sm text-slate-600 leading-relaxed mb-4">
                      {activity.description}
                    </p>

                    <div className="mt-auto">
                      {activity.available === false ? (
                        <span className="inline-flex items-center justify-center px-4 py-2 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold cursor-not-allowed">
                          Bientôt disponible
                        </span>
                      ) : activity.facebookLink ? (
                        <a
                          href={activity.facebookLink}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="inline-flex items-center justify-center px-4 py-2 rounded-full bg-gradient-to-r from-sky-400 to-pink-500 text-white text-xs font-semibold hover:from-sky-500 hover:to-pink-600 transition-all shadow-sm"
                        >
                          Voir plus en images
                        </a>
                      ) : null}
                    </div>
                  </div>
                </motion.div>
              ))}
            </div>
          </div>
        </section>

        {/* BENEFICES – ستيل متناسق مع باقي الموقع */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <h2 className="text-2xl md:text-3xl font-bold text-center mb-10 font-serif text-slate-900">
              Les bienfaits des activités parascolaires
            </h2>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
              {/* Bloc 1 */}
              <motion.div
                initial={{ opacity: 0, x: -20 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5 }}
                className="rounded-3xl bg-gradient-to-br from-sky-100 via-pink-50 to-amber-50 p-6 md:p-7 shadow-md border border-white flex flex-col"
              >
                <div className="flex items-center gap-3 mb-4">
                  <div className="h-10 w-10 rounded-2xl bg-white/80 flex items-center justify-center">
                    <HeartHandshake className="h-6 w-6 text-pink-500" />
                  </div>
                  <h3 className="text-lg md:text-xl font-bold text-slate-900">
                    Développement personnel
                  </h3>
                </div>
                <ul className="space-y-2 text-sm text-slate-700">
                  <li>• Renforcement de la confiance en soi</li>
                  <li>• Développement des compétences sociales</li>
                  <li>• Sens des responsabilités et autonomie</li>
                  <li>• Découverte de nouvelles passions</li>
                </ul>
              </motion.div>

              {/* Bloc 2 */}
              <motion.div
                initial={{ opacity: 0, x: 20 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.5 }}
                className="rounded-3xl bg-white p-6 md:p-7 shadow-md border border-slate-100 flex flex-col"
              >
                <div className="flex items-center gap-3 mb-4">
                  <div className="h-10 w-10 rounded-2xl bg-slate-900 flex items-center justify-center">
                    <Trophy className="h-6 w-6 text-amber-300" />
                  </div>
                  <h3 className="text-lg md:text-xl font-bold text-slate-900">
                    Avantages académiques
                  </h3>
                </div>
                <ul className="space-y-2 text-sm text-slate-700">
                  <li>• Application pratique des connaissances</li>
                  <li>• Stimulation de la curiosité intellectuelle</li>
                  <li>• Développement de la pensée critique</li>
                  <li>• Meilleure concentration et engagement en classe</li>
                </ul>
              </motion.div>
            </div>
          </div>
        </section>
      </div>
    </Layout>
  );
};

export default Activites;
