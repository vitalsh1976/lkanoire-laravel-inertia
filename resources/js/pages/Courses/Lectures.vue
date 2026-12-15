<template>
    <div class="p-2">
        <!-- <Button><Link :href="`/admin/lectures/create?course=${course.id}`">Добавить лекцию в курс</Link></Button> -->
         <Button><Link :href="`/admin/courses/${course.id}/lectures/create`">Добавить лекцию в курс</Link></Button>
        <table
            class="table-auto w-full border-collapse border border-gray-400 my-4"
        >
            <caption class="caption-top text-2xl">
                Лекции курса
                {{
                    course.name
                }}
            </caption>
            <thead>
                <tr>
                    <th class="border border-gray-300 p-4">№п/п</th>
                    <th class="border border-gray-300 p-4">Тема</th>
                    <th class="border border-gray-300 p-4">Преподаватель</th>
                    <th class="border border-gray-300 p-4">Действие</th>
                </tr>
            </thead>
            <!-- <tbody> -->
                <draggable
                    v-model="lectures"
                    tag="tbody"
                    item-key="id"
                    handle=".drag-handle"
                    ghost-class="opacity-40"
                    @end="onDragEnd"
                    class="space-y-3"
                >
                    <template #item="{ element: lecture, index }">
                        <tr>
                            <td class="border border-gray-300 p-4">
                                {{ lecture.order }}
                            </td>
                            <td class="border border-gray-300 p-4">
                                {{ lecture.theme }}
                            </td>
                            <td class="border border-gray-300 p-4">
                                {{ lecture.teacher }}
                            </td>
                            <td class="border border-gray-300 p-4">
                                <div class="flex gap-x-5 justify-center">
                                    <Link
                                        :href="`/admin/courses/${course.id}/lectures/${lecture.id}/edit`"
                                    >
                                        <ClipboardPen />
                                    </Link>
                                    <button
                                        class="cursor-pointer"
                                        type="button"
                                        @click="handleDelete(lecture.id)"
                                    >
                                        <Trash />
                                    </button>
                                    <button v-if="lectures.length > 1"
                                    type="button"
                                    class="drag-handle cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-700"
                                >
                                    <Menu />
                                </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </draggable>
            <!-- </tbody> -->
        </table>
    </div>
</template>

<script setup>
import { ref, watch } from "vue";
import draggable from "vuedraggable";
import { Link, Form } from "@inertiajs/vue3";
import { ClipboardPen, Trash, Menu } from "@lucide/vue";
import { router } from "@inertiajs/vue3";
import Button from "@/components/ui/button/Button.vue";
const props = defineProps({
    lectures: Array,
    course: Object,
});
const handleDelete = (lectureId) => {
    if (confirm("Вы уверены, что хотите удалить лекцию?")) {
        router.delete(`/admin/courses/${props.course.id}/lectures/${lectureId}`); // Запрос отправится только при нажатии "ОК"
    }
};
const lectures = ref([...props.lectures]);

watch(
    () => props.lectures,
    (newLecture) => {
        lectures.value = [...newLecture];
    },
    { deep: true },
);

const onDragEnd = () => {
    const orderedIds = lectures.value.map((lecture) => lecture.id);
    console.log(props.course.id)

    router.post(
        "/admin/lectures/" + props.course.id + "/reorder",
        { ids: orderedIds },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};
</script>

<style scoped></style>
