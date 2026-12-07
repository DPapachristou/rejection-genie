<template>
  <header>
    <div class="site-container flex items-center justify-between h-[76px]">
      <Logo to="/" />
      <nav
        aria-label="Main"
        class="flex gap-7 mobile:hidden"
      >
        <NuxtLink
          v-for="link in links"
          :key="link.id"
          v-slot="{ href, navigate }"
          :to="link.to"
          custom
        >
          <a
            :href="href"
            :class="style.link"
            @click="handleClick($event, link.id, navigate)"
          >
            {{ link.label }}
          </a>
        </NuxtLink>
      </nav>
    </div>
  </header>
</template>

<script setup>
import Logo from "~/components/atoms/Logo.vue";
import { isPlainLeftClick, scrollToSection } from "~/utils/scrollToSection";

import style from "./SiteHeader.module.scss";

// Sections of the landing page.
const links = [
  { id: "how", to: "/#how", label: "How it works" },
  { id: "faq", to: "/#faq", label: "FAQ" },
];

// On the landing page, scroll to the section; elsewhere, go to the landing page at that section.
const handleClick = (event, id, navigate) => {
  if (!isPlainLeftClick(event)) {
    return;
  }

  if (scrollToSection(id)) {
    event.preventDefault();
    return;
  }

  navigate(event);
};
</script>
