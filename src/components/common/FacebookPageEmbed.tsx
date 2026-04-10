import React, { useEffect } from "react";

declare global {
  interface Window {
    FB?: {
      XFBML: { parse: () => void };
    };
  }
}

interface FacebookPageEmbedProps {
  pageUrl: string;
}

const FacebookPageEmbed: React.FC<FacebookPageEmbedProps> = ({ pageUrl }) => {
  useEffect(() => {
    if (window.FB && window.FB.XFBML) {
      window.FB.XFBML.parse();
    }
  }, []);

  return (
    <div className="w-full">
      <div
        className="fb-page"
        data-href={pageUrl}
        data-tabs="timeline"
        data-width=""
        data-height="520"
        data-small-header="false"
        data-adapt-container-width="true"
        data-hide-cover="false"
        data-show-facepile="true"
      >
        <blockquote cite={pageUrl} className="fb-xfbml-parse-ignore">
          <a href={pageUrl}>Groupe Scolaire Achbal Ryad</a>
        </blockquote>
      </div>
    </div>
  );
};

export default FacebookPageEmbed;
