/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    "./storage/framework/views/*.php",
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
  ],
  darkMode: "class",
  theme: {
    extend: {
      fontFamily: {
        sans: ["Oswald"],
      },

      // ✅ Reintroduce Metronic’s CSS variable design tokens
      colors: {
        background: "hsl(var(--background))",
        foreground: "hsl(var(--foreground))",
        "muted-foreground": "hsl(var(--muted-foreground))",
        "secondary-foreground": "hsl(var(--secondary-foreground))",
        border: "hsl(var(--border))",

        // ✅ Metronic expects this alias for `border-border`
        "border-border": "hsl(var(--border))",

        // Optional tokens to prevent further missing errors
        ring: "hsl(var(--ring))",
        input: "hsl(var(--input))",
        accent: "hsl(var(--accent))",
        "accent-foreground": "hsl(var(--accent-foreground))",
      },

      spacing: {
        "5.5": "1.375rem",
        "7.5": "1.875rem",
      },
    },
  },
  plugins: [
    require("@tailwindcss/forms"),
    require("@tailwindcss/typography"),
    require("tailwindcss-animate"), // ✅ Adds Metronic animation utilities
  ],

  safelist: [
    // Keep all kt-* and data-kt-* classes that Metronic uses dynamically
    { pattern: /^kt-/ },
    { pattern: /^data-kt-/ },
  ],
};
