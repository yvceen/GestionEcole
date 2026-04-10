import React from "react";
import { Link } from "react-router-dom";
import {
  Mail,
  Phone,
  MapPin,
  Facebook,
  Instagram,
  MessageCircleMore,
} from "lucide-react";

const Footer = () => {
  return (
    <footer className="bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-slate-100 mt-10">
      <div className="w-full max-w-7xl mx-auto px-4 md:px-8 pt-10 pb-6">
        {/* Main content */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

          {/* School Info */}
          <div>
            <h3 className="text-xl md:text-2xl font-semibold text-white mb-3">
              Groupe Scolaire Achbal Ryad
            </h3>

            <p className="text-sm text-slate-300 leading-relaxed mb-4">
              Une éducation de qualité pour préparer les futures générations,
              dans un cadre moderne, bienveillant et exigeant.
            </p>

            <div className="space-y-2 text-sm">
              <div className="flex items-center gap-2 text-slate-300">
                <MapPin className="h-4 w-4 text-[#ff77a0]" />
                <span>GGHH+57, Titt Mellilen Casablanca</span>
              </div>
              <div className="flex items-center gap-2 text-slate-300">
                <Phone className="h-4 w-4 text-[#ff77a0]" />
                <span>+212 707-64-94-91 / +212 522-51-07-13</span>
              </div>
              <div className="flex items-center gap-2 text-slate-300">
                <Mail className="h-4 w-4 text-[#ff77a0]" />
                <span>ryadachbal@gmail.com</span>
              </div>
            </div>

            {/* Social icons */}
            <div className="flex gap-4 mt-4">
              <a
                href="https://www.facebook.com/profile.php?id=61571825158130"
                target="_blank"
                rel="noopener noreferrer"
                className="text-slate-300 hover:text-blue-400 transition"
              >
                <Facebook className="h-5 w-5" />
              </a>
              <a
                href="https://www.instagram.com/groupe_scolaire_achbal_ryad"
                target="_blank"
                rel="noopener noreferrer"
                className="text-slate-300 hover:text-pink-400 transition"
              >
                <Instagram className="h-5 w-5" />
              </a>
              <a
                href="https://wa.me/212707649491"
                target="_blank"
                rel="noopener noreferrer"
                className="text-slate-300 hover:text-emerald-400 transition"
              >
                <MessageCircleMore className="h-5 w-5" />
              </a>
            </div>
          </div>

          {/* Quick links */}
          <div>
            <h3 className="text-xl font-semibold text-white mb-3">
              Liens Rapides
            </h3>
            <ul className="space-y-2 text-sm">
              {[
                ["Accueil", "/"],
                ["Établissement", "/etablissement"],
                ["Activités", "/activites"],
                ["Événements", "/evenements"],
                ["Infos Pratiques", "/infos-pratiques"],
                ["Contact", "/contact"],
              ].map(([label, path]) => (
                <li key={path}>
                  <Link
                    to={path}
                    className="text-slate-300 hover:text-[#ff77a0] transition"
                  >
                    {label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Schedule */}
          <div>
            <h3 className="text-xl font-semibold text-white mb-3">
              Horaires
            </h3>
            <ul className="space-y-2 text-sm text-slate-300">
              <li>
                <span className="font-medium text-slate-100">
                  Lundi - Jeudi :
                </span>{" "}
                08:30 - 17:00
              </li>
              <li>
                <span className="font-medium text-slate-100">Vendredi :</span>{" "}
                08:30 - 12:30
              </li>
              <li>
                <span className="font-medium text-slate-100">
                  Samedi - Dimanche :
                </span>{" "}
                Fermé
              </li>
            </ul>

            <div className="mt-4 text-sm text-slate-300">
              <p>
                Pour toute question ou demande d&apos;inscription, n&apos;hésitez
                pas à nous contacter par téléphone, e-mail ou via nos réseaux
                sociaux.
              </p>
            </div>
          </div>
        </div>

        {/* Bottom line */}
        <div className="mt-8 border-t border-slate-700 pt-4 text-center text-xs text-slate-400">
          © {new Date().getFullYear()} Groupe Scolaire Achbal Ryad — Tous droits
          réservés.
        </div>
      </div>
    </footer>
  );
};

export default Footer;
