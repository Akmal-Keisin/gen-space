<script setup lang="ts">
import InputError from '@/components/custom-ui/typography/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface UserBioData {
    profile_photo_path?: string | null;
    full_name?: string | null;
    phone_number?: string | null;
    nickname?: string | null;
    birth_city?: string | null;
    date_of_birth?: string | null;
    gender?: 'male' | 'female' | '' | null;
    talent?: string | null;
    interests?: string | null;
    father_name?: string | null;
    father_phone?: string | null;
    mother_name?: string | null;
    mother_phone?: string | null;
}

interface User {
    id: number;
    name: string;
    bio_data?: UserBioData | null;
}

const props = defineProps<{
    user: User;
}>();

const bio = props.user.bio_data || {};

const form = useForm({
    profile_photo_path: bio.profile_photo_path || '',
    full_name: bio.full_name || '',
    phone_number: bio.phone_number || '',
    nickname: bio.nickname || '',
    birth_city: bio.birth_city || '',
    date_of_birth: bio.date_of_birth || '',
    gender: (bio.gender as any) || '',
    talent: bio.talent || '',
    interests: bio.interests || '',
    father_name: bio.father_name || '',
    father_phone: bio.father_phone || '',
    mother_name: bio.mother_name || '',
    mother_phone: bio.mother_phone || '',
});

function submit() {
    form.post(route('master-data.users.data.bio.upsert', props.user.id), { preserveScroll: true });
}
</script>

<template>
    <AppLayout :title="__('user_bio.title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('master-data.users.data', user.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('user_bio.title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('user_bio.subtitle', { name: user.name }) }}</p>
                </div>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>{{ __('user_bio.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="full_name">{{ __('user_bio.label_full_name') }}</Label>
                                <Input
                                    id="full_name"
                                    v-model="form.full_name"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_full_name')"
                                    :aria-invalid="!!form.errors.full_name"
                                />
                                <InputError :message="form.errors.full_name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="phone_number">{{ __('user_bio.label_phone') }}</Label>
                                <Input
                                    id="phone_number"
                                    v-model="form.phone_number"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_phone')"
                                    :aria-invalid="!!form.errors.phone_number"
                                />
                                <InputError :message="form.errors.phone_number" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="nickname">{{ __('user_bio.label_nickname') }}</Label>
                                <Input
                                    id="nickname"
                                    v-model="form.nickname"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_nickname')"
                                    :aria-invalid="!!form.errors.nickname"
                                />
                                <InputError :message="form.errors.nickname" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="birth_city">{{ __('user_bio.label_birth_city') }}</Label>
                                <Input
                                    id="birth_city"
                                    v-model="form.birth_city"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_birth_city')"
                                    :aria-invalid="!!form.errors.birth_city"
                                />
                                <InputError :message="form.errors.birth_city" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="date_of_birth">{{ __('user_bio.label_dob') }}</Label>
                                <Input id="date_of_birth" v-model="form.date_of_birth" type="date" :aria-invalid="!!form.errors.date_of_birth" />
                                <InputError :message="form.errors.date_of_birth" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="gender">{{ __('user_bio.label_gender') }}</Label>
                                <select
                                    id="gender"
                                    v-model="form.gender"
                                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40"
                                    :aria-invalid="!!form.errors.gender"
                                >
                                    <option value="">{{ __('user_bio.placeholder_gender') }}</option>
                                    <option value="male">{{ __('user_bio.gender_male') }}</option>
                                    <option value="female">{{ __('user_bio.gender_female') }}</option>
                                </select>
                                <InputError :message="form.errors.gender" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="profile_photo_path">{{ __('user_bio.label_photo') }}</Label>
                                <Input
                                    id="profile_photo_path"
                                    v-model="form.profile_photo_path"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_photo')"
                                    :aria-invalid="!!form.errors.profile_photo_path"
                                />
                                <InputError :message="form.errors.profile_photo_path" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="father_name">{{ __('user_bio.label_father_name') }}</Label>
                                <Input
                                    id="father_name"
                                    v-model="form.father_name"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_father_name')"
                                    :aria-invalid="!!form.errors.father_name"
                                />
                                <InputError :message="form.errors.father_name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="father_phone">{{ __('user_bio.label_father_phone') }}</Label>
                                <Input
                                    id="father_phone"
                                    v-model="form.father_phone"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_phone')"
                                    :aria-invalid="!!form.errors.father_phone"
                                />
                                <InputError :message="form.errors.father_phone" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="mother_name">{{ __('user_bio.label_mother_name') }}</Label>
                                <Input
                                    id="mother_name"
                                    v-model="form.mother_name"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_mother_name')"
                                    :aria-invalid="!!form.errors.mother_name"
                                />
                                <InputError :message="form.errors.mother_name" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="mother_phone">{{ __('user_bio.label_mother_phone') }}</Label>
                                <Input
                                    id="mother_phone"
                                    v-model="form.mother_phone"
                                    type="text"
                                    :placeholder="__('user_bio.placeholder_phone')"
                                    :aria-invalid="!!form.errors.mother_phone"
                                />
                                <InputError :message="form.errors.mother_phone" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="talent">{{ __('user_bio.label_talent') }}</Label>
                                <textarea
                                    id="talent"
                                    v-model="form.talent"
                                    rows="2"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-all placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :placeholder="__('user_bio.placeholder_talent')"
                                    :aria-invalid="!!form.errors.talent"
                                ></textarea>
                                <InputError :message="form.errors.talent" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="interests">{{ __('user_bio.label_interests') }}</Label>
                                <textarea
                                    id="interests"
                                    v-model="form.interests"
                                    rows="2"
                                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-all placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 focus-visible:outline-none aria-invalid:border-destructive aria-invalid:ring-destructive/20"
                                    :placeholder="__('user_bio.placeholder_interests')"
                                    :aria-invalid="!!form.errors.interests"
                                ></textarea>
                                <InputError :message="form.errors.interests" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing"> {{ __('user_bio.button_save') }} </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="route('master-data.users.data', user.id)">{{ __('user_bio.button_cancel') }}</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
