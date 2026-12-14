/** @type {import('tailwindcss').Config} */
module.exports = {
  // Tailwind busca las clases dentro de las vistas PHP
  content: ["./app/Views/**/*.php"],
  theme: {
    extend: {
      colors: {
        brand: { 50: "#eef6ff", 100: "#d9eaff", 500: "#2563eb", 600: "#1d4ed8", 700: "#1e40af", 900: "#0f1f4d" },
        accent: "#f59e0b",
      },
      fontFamily: {
        sans: ["ui-sans-serif", "system-ui", "Segoe UI", "Roboto", "sans-serif"],
      },
    },
  },
  plugins: [],
};
