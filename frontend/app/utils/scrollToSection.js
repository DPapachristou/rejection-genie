// Smooth scrolling, or instant when the user prefers reduced motion.
export const scrollBehavior = () =>
  window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth";

// Scrolls to a section of the current page. Returns false when the section isn't on this page.
export const scrollToSection = (id) => {
  const target = document.getElementById(id);
  if (!target) {
    return false;
  }

  target.scrollIntoView({ behavior: scrollBehavior() });
  return true;
};

// A plain left click: not one that opens the link in a new tab or window.
export const isPlainLeftClick = (event) =>
  event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey;
