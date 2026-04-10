"use client";

import React, { useState, useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { Menu, X } from "lucide-react";
import TopAdmissionsBanner from "./TopAdmissionsBanner";

const Navbar = () => {
  const [isOpen, setIsOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setScrolled(window.scrollY > 10);
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const navLinks = [
    { path: "/", label: "Accueil" },
    { path: "/etablissement", label: "Établissement" },
    { path: "/activites", label: "Activités" },
    { path: "/evenements", label: "Événements" },
    { path: "/infos-pratiques", label: "Infos Pratiques" },
    { path: "/contact", label: "Contact" },
    // 👇 حيدنا Espace Parents من هنا
  ];

  const isActive = (path: string) => {
    if (path === "/" && location.pathname === "/") return true;
    if (path !== "/" && location.pathname.startsWith(path)) return true;
    return false;
  };

  return (
    <header
      className={`fixed top-0 left-0 right-0 z-50 transition-all duration-300 ${
        scrolled
          ? "bg-white/90 backdrop-blur-md shadow-[0_8px_30px_rgba(15,23,42,0.06)]"
          : "bg-white/70 backdrop-blur-md"
      }`}
    >
      <TopAdmissionsBanner />
      <nav className="w-full max-w-7xl mx-auto px-4 md:px-6">
        <div className="flex items-center justify-between py-3 md:py-4">
          {/* Logo */}
          <Link to="/" className="flex items-center gap-2 md:gap-3">
            <img
              src="imgs/logoupdate.png"
              alt="Logo"
              className="h-10 md:h-14 w-auto transition-transform duration-300 hover:scale-105"
            />
            <div className="flex flex-col leading-tight">
              <span className="font-serif text-lg md:text-2xl font-bold text-slate-800">
                Groupe Scolaire{" "}
                <span className="text-slate-900">Achbal Ryad</span>
              </span>
              <span className="hidden md:inline text-xs text-slate-500">
                Excellence & accompagnement
              </span>
            </div>
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden md:flex items-center gap-1">
            <div className="flex items-center gap-1 rounded-full bg-white/60 backdrop-blur-md px-3 py-1">
              {navLinks.map((link) => (
                <Link
                  key={link.path}
                  to={link.path}
                  className={`px-3 py-1.5 text-sm rounded-full transition-all ${
                    isActive(link.path)
                      ? "text-slate-900 font-semibold bg-slate-100"
                      : "text-slate-700 hover:bg-slate-100"
                  }`}
                >
                  {link.label}
                </Link>
              ))}
            </div>
          </div>

          {/* Mobile Menu Button */}
          <button
            type="button"
            className="md:hidden inline-flex items-center justify-center rounded-full p-2 bg-white/80 shadow-sm text-slate-700"
            onClick={() => setIsOpen(!isOpen)}
          >
            {isOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
        </div>

        {/* Mobile Navigation */}
        <div
          className={`md:hidden overflow-hidden transition-all duration-300 ${
            isOpen ? "max-h-[350px] opacity-100 pb-3" : "max-h-0 opacity-0 pb-0"
          }`}
        >
          <div className="mt-2 rounded-2xl bg-white/95 backdrop-blur-md shadow border border-slate-200/40 py-2">
            {navLinks.map((link) => (
              <Link
                key={link.path}
                to={link.path}
                className={`block px-4 py-2.5 text-sm ${
                  isActive(link.path)
                    ? "text-slate-900 font-semibold bg-slate-100"
                    : "text-slate-700 hover:bg-slate-100"
                }`}
                onClick={() => setIsOpen(false)}
              >
                {link.label}
              </Link>
            ))}
          </div>
        </div>
      </nav>
    </header>
  );
};

export default Navbar;
