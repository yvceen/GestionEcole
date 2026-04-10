import React from "react";
import Layout from "../components/layout/Layout";
import { Calendar } from "lucide-react";
import { motion } from "framer-motion";

type EventItem = {
  id: number;
  title: string;
  description: string;
  image?: string;
  hasImage?: boolean;
  link: string;
  dateLabel: string;
  category: string;
};

const events: EventItem[] = [
  {
    id: 1,
    title: "Spectacle de fin d'année 2024/2025",
    description:
      "Célébration des efforts des élèves tout au long de l'année avec de la musique, des danses et des performances. Les élèves et leurs familles sont invités à participer à cette fête spéciale.",
    image: "/imgs/spct.jpg",
    hasImage: true,
    link: "https://www.facebook.com/share/v/1FiVYgUpsV/",
    dateLabel: "Juin 2025",
    category: "Fête de fin d'année",
  },
  {
    id: 2,
    title: "Activité de l'automne 2025/2026",
    description:
      "Une journée chaleureuse avec des jeux, des ateliers créatifs et des moments de partage pour marquer l'arrivée de l'automne.",
    image: "/imgs/automne.jpeg",
    hasImage: true,
    link: "https://www.facebook.com/share/v/1A7qzZsEiJ/",
    dateLabel: "Automne 2025",
    category: "Activité thématique",
  },
  {
    id: 3,
    title: "La Marche Verte 2025/2026",
    description:
      "Célébration de la Marche Verte avec des activités patriotiques, des chants et des performances pour les élèves.",
    image: "/imgs/mrchvert.jpeg",
    hasImage: true,
    link: "https://www.facebook.com/share/v/1MUT49WK6w/",
    dateLabel: "6 Novembre 2025",
    category: "Célébration nationale",
  },
  {
    id: 4,
    title: "Fête de l'Indépendance 2025/2026",
    description:
      "Célébration de l'Indépendance avec des activités spéciales et des prestations réalisées par les élèves.",
    image: "/imgs/indp.jpg",
    hasImage: true, // had chi men 3endek
    link: "#", // Bientôt
    dateLabel: "18 Novembre 2025",
    category: "Célébration nationale",
  },
  // 👇 من هنا فالي تحت: ما غاديش نفرضو صور، نخليهم بلا Image
  {
    id: 5,
    title: "Journée Portes Ouvertes",
    description:
      "Accueil des nouveaux parents et futurs élèves pour découvrir le campus, les classes et l'approche pédagogique du Groupe Scolaire Achbal Ryad.",
    hasImage: false,
    link: "#",
    dateLabel: "Printemps 2025",
    category: "Rencontre avec les parents",
  },
  {
    id: 6,
    title: "Sortie pédagogique",
    description:
      "Une sortie éducative pour connecter les apprentissages de classe avec le monde réel, à travers des visites culturelles ou scientifiques.",
    hasImage: false,
    link: "#",
    dateLabel: "Mai 2025",
    category: "Sortie scolaire",
  },
  {
    id: 7,
    title: "Journée sportive",
    description:
      "Compétitions sportives, jeux collectifs et activités de motricité pour encourager l'esprit d'équipe et le fair-play.",
    hasImage: false,
    link: "#",
    dateLabel: "Mars 2025",
    category: "Sport & bien-être",
  },
  {
    id: 8,
    title: "Spelling Bee",
    description:
     "Spelling Bee Competition - Winners. Félicitations à nos gagnants : 2AC - Rihana Chalabi, CM2 - Adam Ajaak, CM1 - Arij Hadioui.",
    hasImage: false,
    link: "#",
    dateLabel: "Bientôt",
    category: "Culture & lecture",
  },
  {
    id: 9,
    title: "Journée de l'Environnement",
    description:
      "Ateliers écologiques, plantation d'arbres et actions de sensibilisation pour encourager les élèves à protéger la planète.",
    hasImage: false,
    link: "#",
    dateLabel: "Mai 2025",
    category: "Éco-responsabilité",
  },
  {
    id: 10,
    title: "Cérémonie d'excellence",
    description:
      "Remise de distinctions aux élèves méritants, célébration des réussites scolaires et des efforts fournis durant l'année.",
    hasImage: false,
    link: "#",
    dateLabel: "Fin d'année 2025",
    category: "Récompenses & mérite",
  },
];

const Evenements = () => {
  return (
    <Layout>
      <div className="pt-24 md:pt-28 bg-slate-50 pb-16">
        {/* HERO – Événements */}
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
                  VIE SCOLAIRE
                </p>
                <h1 className="text-3xl md:text-4xl font-bold text-slate-900 mb-4 font-serif">
                  Les moments forts de l&apos;année
                </h1>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed mb-3">
                  Le Groupe Scolaire <span className="text-pink-500 font-semibold">Achbal</span>{" "}
                  <span className="text-sky-500 font-semibold">Ryad</span> rythme l&apos;année
                  scolaire par des événements pédagogiques, culturels et festifs qui
                  renforcent le lien entre élèves, parents et équipe éducative.
                </p>
                <p className="text-sm md:text-base text-slate-700 leading-relaxed">
                  Spectacles, célébrations nationales, activités thématiques et
                  sorties pédagogiques contribuent à une vie scolaire riche et
                  épanouissante.
                </p>
              </motion.div>

              {/* Carte récap Années Scolaires */}
              <motion.div
                initial={{ opacity: 0, x: 25 }}
                whileInView={{ opacity: 1, x: 0 }}
                viewport={{ once: true }}
                transition={{ duration: 0.6 }}
                className="relative"
              >
                <div className="absolute -top-6 -right-6 h-20 w-20 rounded-full bg-pink-200/60 blur-2xl" />
                <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-sky-200/60 blur-3xl" />

                <div className="relative rounded-3xl bg-white/85 backdrop-blur-xl shadow-xl border border-white/70 p-6 md:p-7">
                  <div className="flex items-center gap-3 mb-4">
                    <div className="h-11 w-11 rounded-2xl bg-slate-900 flex items-center justify-center">
                      <Calendar className="h-6 w-6 text-white" />
                    </div>
                    <div>
                      <p className="text-xs uppercase tracking-[0.2em] text-slate-500">
                        Années scolaires
                      </p>
                      <p className="text-sm font-semibold text-slate-900">
                        2024 / 2025 & 2025 / 2026
                      </p>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-3 text-xs md:text-sm">
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Événements majeurs
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Spectacles & fêtes
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Célébrations
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Fêtes nationales & religieuses
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Sorties
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Sorties pédagogiques
                      </p>
                    </div>
                    <div className="rounded-2xl bg-slate-50 p-3 border border-slate-100">
                      <p className="text-[11px] uppercase tracking-wider text-slate-500">
                        Communauté
                      </p>
                      <p className="font-semibold text-slate-900 mt-1">
                        Parents & élèves réunis
                      </p>
                    </div>
                  </div>
                </div>
              </motion.div>
            </div>
          </div>
        </section>

        {/* LISTE D'ÉVÉNEMENTS */}
        <section className="py-14 md:py-16 bg-slate-50">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
              <div>
                <h2 className="text-2xl md:text-3xl font-bold font-serif text-slate-900">
                  Nos événements marquants
                </h2>
                <p className="text-sm md:text-base text-slate-600">
                  Un aperçu des temps forts vécus au sein du Groupe Scolaire Achbal Ryad.
                </p>
              </div>
              <p className="text-xs md:text-sm text-slate-500 max-w-sm">
                Certains événements sont illustrés par des vidéos disponibles sur nos
                réseaux sociaux, d&apos;autres seront publiés prochainement.
              </p>
            </div>

            <div className="grid grid-cols-1 gap-10">
              {events.map((event) => {
                const hasImage = event.hasImage && event.image;

                return (
                  <motion.article
                    key={event.id}
                    initial={{ opacity: 0, y: 20 }}
                    whileInView={{ opacity: 1, y: 0 }}
                    viewport={{ once: true }}
                    transition={{ duration: 0.5 }}
                    className="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-lg transition-shadow flex flex-col md:flex-row border border-slate-100"
                  >
                    {/* Colonne image / placeholder */}
                    <div className="md:w-1/3 relative">
                      {hasImage ? (
                        <>
                          <img
                            src={event.image}
                            alt={event.title}
                            className="w-full h-52 md:h-full object-cover"
                          />
                          <div className="absolute inset-0 bg-gradient-to-t from-black/35 to-transparent md:hidden" />
                        </>
                      ) : (
                        <div className="w-full h-52 md:h-full bg-slate-100 flex items-center justify-center">
                          <span className="text-[11px] md:text-xs font-semibold text-slate-500 tracking-[0.25em] uppercase">
                            Bientôt
                          </span>
                        </div>
                      )}

                      {/* Badges فوق الصورة / placeholder فالموبايل */}
                      <div className="absolute top-3 left-3 md:hidden flex flex-col gap-2">
                        <span className="inline-flex items-center rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-slate-800 shadow-sm">
                          <Calendar className="h-3 w-3 mr-1" />
                          {event.dateLabel}
                        </span>
                        {event.link === "#" && (
                          <span className="inline-flex items-center rounded-full bg-amber-400/90 px-3 py-1 text-[11px] font-semibold text-white shadow-sm">
                            Bientôt
                          </span>
                        )}
                      </div>
                    </div>

                    {/* Content */}
                    <div className="p-6 md:p-7 md:w-2/3 flex flex-col justify-between">
                      <div>
                        <div className="flex flex-wrap items-center gap-3 mb-2">
                          <span className="hidden md:inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-[11px] font-medium text-slate-700">
                            <Calendar className="h-3 w-3 mr-1" />
                            {event.dateLabel}
                          </span>
                          {event.category && (
                            <span className="inline-flex items-center rounded-full bg-pink-50 px-3 py-1 text-[11px] font-medium text-pink-700 border border-pink-100">
                              {event.category}
                            </span>
                          )}
                          {event.link === "#" && (
                            <span className="hidden md:inline-flex items-center rounded-full bg-amber-400/90 px-3 py-1 text-[11px] font-semibold text-white shadow-sm">
                              Bientôt
                            </span>
                          )}
                        </div>
                        <h3 className="text-xl md:text-2xl font-bold mb-3 text-slate-900">
                          {event.title}
                        </h3>
                        <p className="text-sm md:text-base text-slate-600 leading-relaxed">
                          {event.description}
                        </p>
                      </div>

                      {/* Bouton vidéo / Bientôt */}
                      <div className="mt-5">
                        {event.link && event.link !== "#" ? (
                          <a
                            href={event.link}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="inline-flex items-center justify-center px-4 py-2 rounded-full bg-gradient-to-r from-sky-400 to-pink-500 text-white text-xs md:text-sm font-semibold hover:from-sky-500 hover:to-pink-600 transition-all shadow-sm"
                          >
                            Voir la vidéo
                          </a>
                        ) : (
                          <span className="inline-flex items-center justify-center px-4 py-2 rounded-full bg-slate-100 text-slate-500 text-xs md:text-sm font-semibold">
                            Bientôt
                          </span>
                        )}
                      </div>
                    </div>
                  </motion.article>
                );
              })}
            </div>
          </div>
        </section>

        {/* CALENDRIER SCOLAIRE */}
        <section className="py-16 bg-white">
          <div className="w-full max-w-7xl mx-auto px-4 md:px-8">
            <div className="max-w-4xl mx-auto text-center mb-8">
              <h2 className="text-2xl md:text-3xl font-bold mb-3 font-serif text-slate-900">
                Calendrier scolaire (aperçu)
              </h2>
              <p className="text-sm md:text-base text-slate-600">
                Les principales dates de l&apos;année scolaire. Pour plus de
                détails, l&apos;administration reste à votre disposition.
              </p>
            </div>

            <div className="overflow-x-auto bg-white/95 backdrop-blur-md shadow-xl rounded-2xl border border-slate-100">
              <table className="min-w-full text-left text-sm md:text-base">
                <thead>
                  <tr className="bg-gradient-to-r from-pink-100 via-white to-sky-100">
                    <th className="px-6 py-4 font-semibold text-slate-700 border-b">
                      Événement
                    </th>
                    <th className="px-6 py-4 font-semibold text-slate-700 border-b">
                      Date
                    </th>
                  </tr>
                </thead>
                <tbody className="text-slate-800">
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Rentrée scolaire</td>
                    <td className="px-6 py-3">1er Septembre 2024</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Vacances d&apos;automne</td>
                    <td className="px-6 py-3">20 Octobre - 5 Novembre 2024</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Vacances d&apos;hiver</td>
                    <td className="px-6 py-3">15 Décembre 2024 - 3 Janvier 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">
                      Examens du premier semestre
                    </td>
                    <td className="px-6 py-3">15 - 26 Janvier 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Vacances de printemps</td>
                    <td className="px-6 py-3">24 Mars - 8 Avril 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Fête du Travail</td>
                    <td className="px-6 py-3">1er Mai 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Examens du Bac</td>
                    <td className="px-6 py-3">5 - 9 Juin 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">
                      Examens du Certificat d&apos;Enseignement Primaire
                    </td>
                    <td className="px-6 py-3">1er Juin 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">
                      Examens du Brevet de Technicien Supérieur
                    </td>
                    <td className="px-6 py-3">10 - 12 Juin 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Vacances d&apos;été</td>
                    <td className="px-6 py-3">15 Juin - 31 Août 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Fête du Trône</td>
                    <td className="px-6 py-3">30 Juillet 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition">
                    <td className="px-6 py-3 font-medium">Aïd al-Fitr</td>
                    <td className="px-6 py-3">21 - 23 Avril 2025</td>
                  </tr>
                  <tr className="hover:bg-slate-50 transition rounded-b-2xl">
                    <td className="px-6 py-3 font-medium">Aïd al-Adha</td>
                    <td className="px-6 py-3">28 Juin 2025</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </div>
    </Layout>
  );
};

export default Evenements;
