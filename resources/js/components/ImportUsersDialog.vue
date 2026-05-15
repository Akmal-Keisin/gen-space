<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTrans } from '@/composables/useTrans';
import { router } from '@inertiajs/vue3';
import { Download, FileUp, Upload, AlertCircle, CheckCircle2, Info } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const { __ } = useTrans();
const selectedFile = ref<File | null>(null);
const uploading = ref(false);
const fileInput = ref<HTMLInputElement | null>(null);

function handleFileSelect(event: Event) {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        selectedFile.value = target.files[0];
    }
}

function downloadTemplate() {
    window.location.href = route('master-data.users.import.template');
}

function handleImport() {
    if (!selectedFile.value) {
        return;
    }

    uploading.value = true;

    const formData = new FormData();
    formData.append('file', selectedFile.value);

    router.post(route('master-data.users.import'), formData, {
        onSuccess: () => {
            selectedFile.value = null;
            if (fileInput.value) {
                fileInput.value.value = '';
            }
            emit('update:open', false);
            uploading.value = false;
        },
        onError: () => {
            uploading.value = false;
        },
        onFinish: () => {
            uploading.value = false;
        },
    });
}

function closeDialog() {
    if (!uploading.value) {
        selectedFile.value = null;
        if (fileInput.value) {
            fileInput.value.value = '';
        }
        emit('update:open', false);
    }
}
</script>

<template>
    <Dialog :open="props.open" @update:open="closeDialog">
        <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2">
                    <Upload class="h-5 w-5" />
                    Import Users
                </DialogTitle>
                <DialogDescription>
                    Upload an Excel file to import users with their additional data
                </DialogDescription>
            </DialogHeader>

            <div class="space-y-6">
                <!-- Download Template Section -->
                <div class="rounded-lg border bg-muted/50 p-4">
                    <div class="flex items-start gap-3">
                        <Download class="h-5 w-5 text-primary mt-0.5" />
                        <div class="flex-1 space-y-2">
                            <h3 class="font-medium">Step 1: Download Template</h3>
                            <p class="text-sm text-muted-foreground">
                                Download the Excel template with proper headers and an example row
                            </p>
                            <Button @click="downloadTemplate" variant="outline" size="sm">
                                <Download class="mr-2 h-4 w-4" />
                                Download Template
                            </Button>
                        </div>
                    </div>
                </div>

                <!-- Instructions Section -->
                <div class="rounded-lg border bg-blue-50 dark:bg-blue-950 p-4">
                    <div class="flex gap-3">
                        <Info class="h-5 w-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" />
                        <div class="space-y-2">
                            <p class="font-medium text-blue-900 dark:text-blue-100">Important Instructions:</p>
                            <ul class="list-disc list-inside space-y-1 text-sm text-blue-800 dark:text-blue-200">
                                <li><strong>Required fields:</strong> Name, Phone Number, Password</li>
                                <li><strong>Phone numbers must be unique</strong> - existing users will be updated</li>
                                <li>All other fields are optional and can be left empty</li>
                                <li>Use exact values for dropdown fields (gender, status, etc.)</li>
                                <li>Date format: YYYY-MM-DD (e.g., 2000-01-15)</li>
                                <li>Year fields must be between 1950 and {{ new Date().getFullYear() + 1 }}</li>
                                <li>Remove the example row from the template before importing</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Validation Rules Section -->
                <div class="rounded-lg border p-4 space-y-3">
                    <h3 class="font-medium flex items-center gap-2">
                        <CheckCircle2 class="h-4 w-4 text-green-600" />
                        Field Validations
                    </h3>
                    <div class="grid gap-2 text-sm">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <strong>Gender:</strong>
                                <span class="text-muted-foreground"> male, female</span>
                            </div>
                            <div>
                                <strong>Is SMK:</strong>
                                <span class="text-muted-foreground"> yes, no, true, false</span>
                            </div>
                        </div>
                        <div>
                            <strong>Senior High Status:</strong>
                            <span class="text-muted-foreground"> enrolled, graduated, dropped</span>
                        </div>
                        <div>
                            <strong>College Status:</strong>
                            <span class="text-muted-foreground"> enrolled, leave, graduated, dropped</span>
                        </div>
                        <div>
                            <strong>Employment Status:</strong>
                            <span class="text-muted-foreground"> working, open_to_work, not_working</span>
                        </div>
                        <div>
                            <strong>Employment Type:</strong>
                            <span class="text-muted-foreground">
                                full_time, freelance, part_time, contract, volunteer, internship
                            </span>
                        </div>
                        <div>
                            <strong>Marriage Status:</strong>
                            <span class="text-muted-foreground"> ready_to_marry, not_ready, open_to_guidance</span>
                        </div>
                    </div>
                </div>

                <!-- File Upload Section -->
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <FileUp class="h-5 w-5 text-primary mt-0.5" />
                        <div class="flex-1">
                            <h3 class="font-medium">Step 2: Upload Excel File</h3>
                            <p class="text-sm text-muted-foreground">Select your filled Excel file to import</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="file">Excel File (max 10MB)</Label>
                        <Input
                            id="file"
                            ref="fileInput"
                            type="file"
                            accept=".xlsx,.xls"
                            @change="handleFileSelect"
                            :disabled="uploading"
                        />
                        <p v-if="selectedFile" class="text-sm text-muted-foreground">
                            Selected: {{ selectedFile.name }} ({{ (selectedFile.size / 1024).toFixed(2) }} KB)
                        </p>
                    </div>
                </div>

                <!-- Import Behavior Alert -->
                <div class="rounded-lg border bg-amber-50 dark:bg-amber-950 p-4">
                    <div class="flex gap-3">
                        <AlertCircle class="h-5 w-5 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0" />
                        <div class="text-sm text-amber-800 dark:text-amber-200">
                            <strong>Import Behavior:</strong> If a phone number already exists, the user's data will be
                            updated. If it's a new phone number, a new user will be created. Empty cells will be skipped.
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2 pt-4 border-t">
                    <Button variant="outline" @click="closeDialog" :disabled="uploading"> Cancel </Button>
                    <Button @click="handleImport" :disabled="!selectedFile || uploading">
                        <Upload class="mr-2 h-4 w-4" />
                        {{ uploading ? 'Importing...' : 'Import Users' }}
                    </Button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
