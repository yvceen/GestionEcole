
import React from 'react';
import Footer from './Footer';
import FloatingWhatsApp from '../FloatingWhatsApp';

interface LayoutProps {
  children: React.ReactNode;
}

const Layout = ({ children }: LayoutProps) => {
  return (
    <div className="flex flex-col min-h-screen">
      <main className="flex-grow pt-16">
        {children}
      </main>
      <FloatingWhatsApp />
      <Footer />
    </div>
  );
};

export default Layout;
