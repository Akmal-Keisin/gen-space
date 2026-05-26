<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import {
  MonthPickerCell,
  MonthPickerCellTrigger,
  MonthPickerGrid,
  MonthPickerGridBody,
  MonthPickerGridRow,
  MonthPickerHeader,
  MonthPickerHeading,
  MonthPickerNext,
  MonthPickerPrev,
  MonthPickerRoot,
} from 'reka-ui';
import { CalendarDate } from '@internationalized/date';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { Button } from '@/components/ui/button';
import { CalendarIcon, ChevronLeft, ChevronRight } from 'lucide-vue-next';

const props = defineProps<{
  modelValue?: string; // Format: "YYYY-MM"
}>();

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void;
}>();

// Popover open state
const isOpen = ref(false);

// Local placeholder state for year navigation in reka-ui
const placeholder = ref<CalendarDate>((() => {
  if (props.modelValue) {
    const [year, month] = props.modelValue.split('-').map(Number);
    if (!isNaN(year) && !isNaN(month)) {
      return new CalendarDate(year, month, 1);
    }
  }
  const today = new Date();
  return new CalendarDate(today.getFullYear(), today.getMonth() + 1, 1);
})());

// Internal date used for reka-ui v-model binding
const internalDate = computed({
  get() {
    if (!props.modelValue) return undefined;
    const [year, month] = props.modelValue.split('-').map(Number);
    if (isNaN(year) || isNaN(month)) return undefined;
    return new CalendarDate(year, month, 1);
  },
  set(value) {
    if (value) {
      const formatted = `${value.year}-${String(value.month).padStart(2, '0')}`;
      emit('update:modelValue', formatted);
      // Close popover after selection
      isOpen.value = false;
    }
  }
});

// Sync placeholder when modelValue changes from outside
watch(() => props.modelValue, (newVal) => {
  if (newVal) {
    const [year, month] = newVal.split('-').map(Number);
    if (!isNaN(year) && !isNaN(month)) {
      placeholder.value = new CalendarDate(year, month, 1);
    }
  }
});

// Format display text for the trigger button
const displayFormat = computed(() => {
  if (!props.modelValue) return 'Select month';
  const [yearStr, monthStr] = props.modelValue.split('-');
  const year = parseInt(yearStr);
  const month = parseInt(monthStr);
  if (isNaN(year) || isNaN(month)) return 'Select month';
  const date = new Date(year, month - 1);
  return date.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
});
</script>

<template>
  <Popover v-model:open="isOpen">
    <PopoverTrigger as-child>
      <Button
        variant="outline"
        class="w-[200px] justify-start text-left font-normal h-10 border-border bg-background hover:bg-accent/50 transition-colors duration-200"
      >
        <CalendarIcon class="mr-2 h-4 w-4 text-muted-foreground shrink-0" />
        <span class="truncate">{{ displayFormat }}</span>
      </Button>
    </PopoverTrigger>
    <PopoverContent class="w-auto p-3" align="start">
      <MonthPickerRoot
        v-model="internalDate"
        v-model:placeholder="placeholder"
        class="w-[280px]"
        v-slot="{ grid }"
      >
        <MonthPickerHeader class="flex items-center justify-between space-x-2 pb-4">
          <MonthPickerPrev class="inline-flex items-center justify-center rounded-md border border-input bg-transparent text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100">
            <ChevronLeft class="h-4 w-4" />
          </MonthPickerPrev>
          <MonthPickerHeading class="text-sm font-semibold select-none" />
          <MonthPickerNext class="inline-flex items-center justify-center rounded-md border border-input bg-transparent text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 h-7 w-7 bg-transparent p-0 opacity-50 hover:opacity-100">
            <ChevronRight class="h-4 w-4" />
          </MonthPickerNext>
        </MonthPickerHeader>
        <MonthPickerGrid class="w-full border-collapse">
          <MonthPickerGridBody>
            <MonthPickerGridRow
              v-for="(row, index) in grid.rows"
              :key="index"
              class="flex w-full mt-2 gap-2 justify-between"
            >
              <MonthPickerCell
                v-for="month in row"
                :key="month.toString()"
                :date="month"
                class="relative p-0 text-center text-sm focus-within:relative focus-within:z-20 [&:has([data-selected])]:rounded-md flex-1"
              >
                <MonthPickerCellTrigger
                  :month="month"
                  class="inline-flex items-center justify-center rounded-md text-sm ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-9 w-full p-0 font-normal aria-selected:opacity-100 data-[selected]:bg-primary data-[selected]:text-primary-foreground data-[selected]:hover:bg-primary data-[selected]:hover:text-primary-foreground data-[selected]:focus:bg-primary data-[selected]:focus:text-primary-foreground data-[disabled]:text-muted-foreground data-[disabled]:opacity-30"
                />
              </MonthPickerCell>
            </MonthPickerGridRow>
          </MonthPickerGridBody>
        </MonthPickerGrid>
      </MonthPickerRoot>
    </PopoverContent>
  </Popover>
</template>