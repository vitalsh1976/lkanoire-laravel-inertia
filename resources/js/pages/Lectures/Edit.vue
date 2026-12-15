<template>
    <div class="container p-3">
        <h3 class="text-xl">Редактирование лекции</h3>
        <form @submit.prevent="submit">
            <div class="m-2">
                <Label>Тема лекции</Label>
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
                <Label>Курс</Label>
                <Select v-model="form.course_id">
                    <SelectTrigger class="w-ful">
                        <SelectValue placeholder="Выберите курс" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="course in courses"
                            :value="course.id"
                            >{{ course.name }}</SelectItem
                        >
                    </SelectContent>
                </Select>
            </div>
            <div class="m-2">
                <Label for="teacher">Преподаватель</Label>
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
            <h3>Файлы</h3>
            <div class="flex flex-col gap-y-2">
                <draggable
                    v-model="files"
                    item-key="id"
                    handle=".drag-handle"
                    ghost-class="opacity-40"
                    @end="onDragEnd"
                    class="space-y-3"
                >
                    <template #item="{ element: file, index }">
                        <Attachment size="sm" class="w-full">
                            <AttachmentMedia>
                                <FileTextIcon />
                            </AttachmentMedia>
                            <AttachmentContent>
                                <AttachmentTitle>{{
                                    file.original_name
                                }}</AttachmentTitle>
                                <div class="flex gap-x-3">
                                    <AttachmentDescription>{{
                                        file.size
                                            ? (file.size / 1024 / 1024).toFixed(
                                                  2,
                                              ) + " Мб"
                                            : ""
                                    }}</AttachmentDescription>
                                    <AttachmentDescription>{{
                                        file.video_time
                                    }}</AttachmentDescription>
                                    <AttachmentDescription>{{
                                        file.page_qty
                                    }}</AttachmentDescription>
                                    <AttachmentDescription>{{
                                        file.extension
                                    }}</AttachmentDescription>
                                    <AttachmentDescription>
                                        <a
                                            :href="`/admin/files/${file.id}/download`"
                                            >Скачать</a
                                        >
                                    </AttachmentDescription>
                                </div>
                            </AttachmentContent>
                            <AttachmentActions>
                                <button
                                    type="button"
                                    class="drag-handle cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-700"
                                >
                                    <Menu />
                                </button>
                            </AttachmentActions>
                            <AttachmentActions
                                @click.prevent="deleteFile(file.id)"
                            >
                                <AttachmentAction aria-label="Cancel upload">
                                    <XIcon />
                                </AttachmentAction>
                            </AttachmentActions>
                        </Attachment>
                    </template>
                </draggable>
            </div>
            <Label class="mt-10">Добавить файлы</Label>
            <div
                v-for="(item, index) in form.items"
                :key="item.id"
                class="my-3"
            >
                <div class="flex gap-x-10">
                    <Input
                        type="file"
                        @change="handleFileChange($event, index)"
                    />

                    <Button
                        variant="destructive"
                        size="sm"
                        v-if="form.items.length > 1"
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

            <Button type="button" @click="addFileField" variant="secondary"
                >+ Добавить файл</Button
            >
            <div class="my-4 text-right">
                <Button
                    class="cursor-pointer ml-2"
                    type="submit"
                    :disabled="form.processing"
                    >Изменить лекцию</Button
                >
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, watch } from "vue";
import draggable from "vuedraggable";
import { Label } from "@/components/ui/label";
import { Spinner } from "@/components/ui/spinner";
import { FileTextIcon, XIcon, Menu } from "@lucide/vue";
import {
    Attachment,
    AttachmentAction,
    AttachmentActions,
    AttachmentContent,
    AttachmentDescription,
    AttachmentMedia,
    AttachmentTitle,
} from "@/components/ui/attachment";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Form, router, useForm } from "@inertiajs/vue3";

const props = defineProps({
    courses: Array,
    lecture: Object,
    course: Object
});
const files = ref([...props.lecture.files]);

watch(
    () => props.lecture.files,
    (newFiles) => {
        files.value = [...newFiles];
    },
    { deep: true },
);

const onDragEnd = () => {
    const orderedIds = files.value.map((file) => file.id);

    router.post(
        "/admin/lectures/" + props.lecture.id + "/files/reorder",
        { ids: orderedIds },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};

let nextId = 1; // счетчик для уникальных ключей

const form = useForm({
    // Храним массив объектов с уникальным id
    items: [{ id: nextId++, file: null }],
    id: props.lecture.id,
    theme: props.lecture.theme,
    course_id: props.lecture.course_id,
    teacher: props.lecture.teacher,
    // files: props.lecture.files,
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
};

const submit = () => {
    // Преобразуем структуру перед отправкой, чтобы на бэкенд улетел простой массив files[]
    form.transform((data) => ({
        ...data,
        _method: "put",
        files: data.items.map((item) => item.file),
    })).post(`/admin/courses/${form.course_id}/lectures/${form.id}`, {
        forceFormData: true,
        onSuccess: () => {
            nextId = 1;
            form.reset();
        },
    });
};
const deleteFile = (id) => {
    if (confirm("Вы уверены, что хотите удалить файл?")) {
        router.delete(`/admin/files/${id}/delete`, {
            only: ["lecture"], // Обновит весь объект lecture, включая lecture.files
            preserveScroll: true, // Не скроллит страницу наверх
            preserveState: true, // Сохраняет открытые модалки и введённые поля формы
        });
    }
};
</script>
