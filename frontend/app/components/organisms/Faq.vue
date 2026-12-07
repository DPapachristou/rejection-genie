<template>
  <section
    id="faq"
    class="py-28 mobile:py-[72px]"
  >
    <div class="site-container grid grid-cols-[1fr_1.4fr] gap-[72px] mobile:grid-cols-1 mobile:gap-8">
      <div>
        <h2 :class="style.title">Before you summon the genie.</h2>
        <p
          class="mt-4"
          :class="style.intro"
        >
          The questions people usually ask first.
        </p>
      </div>
      <div>
        <details
          v-for="item in questions"
          :key="item.question"
          :open="item.open"
          :class="style.item"
        >
          <summary
            class="flex items-center justify-between gap-4 py-[22px]"
            :class="style.question"
          >
            {{ item.question }}
          </summary>
          <p
            class="pb-[22px]"
            :class="style.answer"
          >
            {{ item.answer }}
          </p>
        </details>
      </div>
    </div>
  </section>
</template>

<script setup>
import style from "./Faq.module.scss";

// Checked against the backend: see the notes on each answer.
const questions = [
  {
    // The backend never writes the CV to the database or to disk. It sends it inline (a base64 file part)
    // in one Chat Completions request, not through the Files API. OpenAI keeps API requests for up to
    // 30 days for abuse monitoring and doesn't train on API data:
    // https://developers.openai.com/api/docs/guides/your-data
    question: "Do you store my CV?",
    answer:
      "No, we don't save it. It's sent once to OpenAI to write your analysis. OpenAI may keep it for up to 30 days to check for abuse, and doesn't use it for training.",
    open: true,
  },
  {
    question: "How accurate is it?",
    answer:
      "Nobody but the company knows the exact reason. The genie gives you the most likely ones, based on what you shared, and says so.",
    open: false,
  },
  {
    // No accounts and no payments. Limits: per IP, the throttle on POST /api/wizard/submit
    // (backend/routes/api.php); in total, services.openai.daily_limit. No numbers here, so the copy
    // stays true when they change.
    question: "Is it free?",
    answer: "Yes. No account, no card. There's a limit of a few analyses per hour to keep it that way.",
    open: false,
  },
  {
    // The prompt asks for the analysis in the language of the role title and free-text answers.
    question: "Can I write in Greek?",
    answer: "Yes. The answer comes back in the language you write in.",
    open: false,
  },
  {
    // Results are only reachable by their random UUID link, and the results page is noindex.
    question: "Who can see my results?",
    answer: "Only people you share the private link with. Results aren't listed or indexed.",
    open: false,
  },
];
</script>
