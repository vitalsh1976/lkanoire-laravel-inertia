<template>
    <div class="p-2">
        <div>
            <Link as="button" class="rounded-full border p-2 my-2 cursor-pointer bg-cyan-500 text-white hover:bg-cyan-700 transition duration-400 ease-in-out" href="/admin/lectures/create">Добавить лекцию</Link>
        </div>
        <table class="table-auto w-1/2 border-collapse border border-gray-400 my-4">
            <caption class="caption-top text-2xl">
                Данные о лекциях
            </caption>
            <thead>
                <tr>
                    <th class="border border-gray-300 p-4">Тема</th>
                    <th class="border border-gray-300 p-4">Преподаватель</th>
                    <th class="border border-gray-300 p-4">Действие</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="lecture in lectures">
                    <td class="border border-gray-300 p-4">{{ lecture.theme }}</td>
                    <td class="border border-gray-300 p-4">{{ lecture.teacher }}</td>
                    <td class="border border-gray-300 p-4">
                        <div class="flex gap-x-5 justify-center">
                            <Link :href="`/admin/lectures/${lecture.id}/edit`">
                                <ClipboardPen />
                            </Link>
                            <button
                                class="cursor-pointer"
                                type="button"
                                @click="handleDelete(lecture.id)"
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
    lectures: Array,
});
const handleDelete = (lectureId) => {
    if (confirm("Вы уверены, что хотите удалить этот курс?")) {
        router.delete(`/admin/lectures/${lectureId}`); // Запрос отправится только при нажатии "ОК"
    }
};
</script>

<style scoped></style>
