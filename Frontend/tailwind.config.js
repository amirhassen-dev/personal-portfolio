/** @type {import('tailwindcss').Config} */
export default {
  content: ["./index.html", "./src/**/*.{vue,js,ts,jsx,tsx}"],
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        canvas: {
          DEFAULT: "#080D14",
          light: "#F8FAFC",
        },
        surface: {
          DEFAULT: "#0D1420",
          dark: "#0D1420",
          card: "#101A28",
          elevated: "#152234",
          hover: "#162438",
        },
        accent: {
          DEFAULT: "#24C9CF",
          primary: "#24C9CF",
          secondary: "#36D6B0",
        },
        ink: {
          primary: "#F4F7FA",
          secondary: "#A1ACBA",
          muted: "#6E7B8B",
        },
        brand: {
          cyan: "#24C9CF",
          teal: "#36D6B0",
          green: "#36D6B0",
          emerald: "#36D6B0",
        },
      },
      fontFamily: {
        sans: ["Inter", "system-ui", "-apple-system", "sans-serif"],
        display: ["Manrope", "Inter", "system-ui", "sans-serif"],
        mono: ["JetBrains Mono", "Fira Code", "ui-monospace", "monospace"],
      },
      boxShadow: {
        "glow-cyan": "0 0 24px -8px rgba(36, 201, 207, 0.35)",
        "glow-green": "0 0 24px -8px rgba(54, 214, 176, 0.35)",
        "card-dark":
          "0 1px 0 rgba(255, 255, 255, 0.03) inset, 0 12px 32px -16px rgba(0, 0, 0, 0.55)",
        "card-light":
          "0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px -12px rgba(15, 23, 42, 0.08)",
      },
      borderRadius: {
        card: "1rem",
      },
    },
  },
  plugins: [],
};
