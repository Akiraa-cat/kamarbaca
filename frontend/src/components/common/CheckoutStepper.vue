<template>
  <div class="stepper">
    <template v-for="(step, index) in steps" :key="step.key">
      <div
        class="stepper-step"
        :class="{
          active: currentStep === step.key,
          done: isDone(index),
        }"
      >
        <div class="stepper-circle">
          <svg v-if="isDone(index)" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          <span v-else>{{ index + 1 }}</span>
        </div>
        <span class="step-label">{{ step.label }}</span>
      </div>

      <div
        v-if="index < steps.length - 1"
        class="stepper-line"
        :class="{ done: isDone(index) }"
      />
    </template>
  </div>
</template>

<script setup>
const props = defineProps({
  steps:       { type: Array, required: true },
  currentStep: { type: String, required: true },
})

const stepKeys = props.steps.map(s => s.key)

function isDone(index) {
  const currentIndex = stepKeys.indexOf(props.currentStep)
  return index < currentIndex
}
</script>

<style scoped>
.stepper {
  display: flex;
  align-items: center;
  gap: 0;
}
.stepper-step {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.82rem;
  font-family: var(--font-display);
  font-weight: 500;
  color: var(--color-text-muted);
  white-space: nowrap;
}
.stepper-step.active { color: var(--color-accent); }
.stepper-step.done   { color: var(--color-primary); }
.stepper-circle {
  width: 28px; height: 28px;
  border-radius: 50%;
  border: 2px solid currentColor;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.75rem;
  font-weight: 700;
  flex-shrink: 0;
}
.stepper-step.active .stepper-circle {
  background: var(--color-accent);
  border-color: var(--color-accent);
  color: white;
}
.stepper-step.done .stepper-circle {
  background: var(--color-primary);
  border-color: var(--color-primary);
  color: white;
}
.stepper-line {
  flex: 1;
  height: 2px;
  background: var(--color-border);
  margin: 0 0.5rem;
  min-width: 40px;
}
.stepper-line.done { background: var(--color-primary); }
.step-label { display: none; }
@media (min-width: 640px) { .step-label { display: inline; } }
</style>