<template>
    <div class="container p-3">
        <h3 class="text-xl">Создание лекции</h3>
        <form @submit.prevent="submit">
            <div class="m-2">
                <Input
                    placeholder="Тема лекции"
                    type="text"
                    v-model="form.theme"
                    @input="form.clearErrors('theme')"
                />
                <span
                    class="text-red-500 text-[12px]"
                    v-if="form.errors.theme"
                    >{{ form.errors.theme }}</span
                >
            </div>
            <div class="m-2">
                <Select
                    v-model="form.course"
                    :disabled="Boolean(props.course_id)"
                >
                    <SelectTrigger class="w-full">
                        <SelectValue placeholder="Выберите курс" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="course in courses"
                            :value="String(course.id)"
                            >{{ course.name }}</SelectItem
                        >
                    </SelectContent>
                </Select>
            </div>
            <div class="m-2">
                <Input
                    placeholder="преподаватель"
                    type="text"
                    v-model="form.teacher"
                    @input="form.clearErrors('teacher')"
                />
                <span
                    class="text-red-500 text-[12px]"
                    v-if="form.errors.teacher"
                    >{{ form.errors.teacher }}</span
                >
            </div>
            <Label class="mt-4 mb-2">Добавить файлы</Label>
            <div
                v-for="(item, index) in form.items"
                :key="item.id"
                class="mb-3"
            >
                <div class="flex gap-x-10">
                    <Input
                        type="file"
                        @change="handleFileChange($event, index)"
                    />

                    <Button
                        v-if="form.items.length > 1"
                        variant="destructive"
                        size="sm"
                        type="button"
                        @click="removeFileField(index)"
                    >
                        Удалить
                    </Button>
                </div>
                <!-- Вывод ошибки строго под тем инпутом, где допущена ошибка -->
                <div
                    v-if="form.errors[`files.${index}`]"
                    style="color: red; font-size: 14px"
                >
                    {{ form.errors[`files.${index}`] }}
                </div>
            </div>

            <!-- Общая ошибка массива (например, если не прикреплено ни одного файла) -->
            <div
                v-if="form.errors.files"
                style="color: red; margin-bottom: 10px"
            >
                {{ form.errors.files }}
            </div>

            <Button type="button" @click="addFileField" variant="secondary">+ Добавить файл</Button>
            <div class="my-4 text-right">
                <Button
                    class="cursor-pointer ml-2"
                    type="submit"
                    :disabled="form.processing"
                    >Создать лекцию</Button
                >
            </div>
        </form>
    </div>
</template>

<script setup>
import { Label } from "@/components/ui/label";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Form, useForm } from "@inertiajs/vue3";

const props = defineProps({
    courses: Array,
    course_id: [String, Number, null],
});

let nextId = 1; // счетчик для уникальных ключей

const form = useForm({
    // Храним массив объектов с уникальным id
    items: [{ id: nextId++, file: null }],
    theme: "",
    course: props.course_id ? String(props.course_id) : "",
    teacher: "",
});

// Кнопка "+"
const addFileField = () => {
    form.items.push({ id: nextId++, file: null });
};

// Кнопка "Удалить"
const removeFileField = (index) => {
    form.items.splice(index, 1);
};

// Записываем выбранный файл
const handleFileChange = (event, index) => {
    // Обратите внимание на [0] — берем первый файл из FileList
    form.items[index].file = event.target.files[0] || null;
    console.log(form);
};

const submit = () => {
    // Преобразуем структуру перед отправкой, чтобы на бэкенд улетел простой массив files[]
    form.transform((data) => ({
        ...data,
        files: data.items.map((item) => item.file),
    })).post(`/admin/courses/${form.course}/lectures`, {
        forceFormData: true,
        onSuccess: () => {
            nextId = 1;
            form.reset();
            console.log(data);
        },
    });
};
</script>
