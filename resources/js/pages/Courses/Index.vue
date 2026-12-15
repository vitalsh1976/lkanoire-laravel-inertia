<template>
    <div class="p-2">
        <div>
            <Link as="button" class="rounded-full border p-2 my-2 cursor-pointer bg-cyan-500 text-white hover:bg-cyan-700 transition duration-400 ease-in-out" href="/admin/courses/create">Добавить курс</Link>
        </div>
        <table class="table-auto w-full border-collapse border border-gray-400 my-4">
            <caption class="caption-top text-2xl">
                Данные о курсах
            </caption>
            <thead>
                <tr>
                    <th class="border border-gray-300 p-4">Наименование</th>
                    <th class="border border-gray-300 p-4"></th>
                    <th class="border border-gray-300 p-4">Действие</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="course in courses">
                    <td class="border border-gray-300 p-4">{{ course.name }}</td>
                    <td class="border border-gray-300 p-4"><Link :href="`/admin/courses/${course.id}/lectures`">Смотреть лекции</Link></td>
                    <td class="border border-gray-300 p-4">
                        <div class="flex gap-x-5 justify-center">
                            <Link :href="`/admin/courses/${course.id}/edit`">
                                <ClipboardPen />
                            </Link>
                            <button
                                class="cursor-pointer"
                                type="button"
                                @click="handleDelete(course.id)"
                            >
                                <Trash />
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { Link, Form } from "@inertiajs/vue3";
import { ClipboardPen, Trash } from "@lucide/vue";
import { router } from "@inertiajs/vue3";
defineProps({
    courses: Array,
});
const handleDelete = (courseId) => {
    if (confirm("Вы уверены, что хотите удалить этот курс?")) {
        router.delete(`/admin/courses/${courseId}`); // Запрос отправится только при нажатии "ОК"
    }
};
</script>

<style scoped></style>
