/** @type {import('tailwindcss').Config} */
module.exports = {
content: [
    "./*.{html,php,js,ts,jsx,tsx}",               // fichiers à la racine
    "./proprietaires/*.{html,php,js,ts,jsx,tsx}", // tous les fichiers dans proprietaires et sous-dossiers
    "./proprietes/*.{html,php,js,ts,jsx,tsx}",   // idem pour proprietes
    "./contrats/*.{html,php,js,ts,jsx,tsx}",     // idem pour contrats
    "./locataires/*.{html,php,js,ts,jsx,tsx}",   // idem pour locataires
  ],
  theme: {
    extend: {
      // ici tu peux ajouter tes couleurs, polices, tailles, etc.
    },
  },
  plugins: [
    // ici tu peux ajouter des plugins Tailwind si besoin
  ],
};
