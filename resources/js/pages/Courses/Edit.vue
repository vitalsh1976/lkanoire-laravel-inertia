<template>
    <div class="container p-3">
        <h3 class="text-xl">Изменение курса</h3>
        <Form
            :action="`/admin/courses/${course.id}`"
            method="put"
            #default="{ errors, processing, clearErrors }"
        >
            <div class="m-2">
                <Input
                    type="text"
                    name="name"
                    @input="clearErrors('name')"
                    :defaultValue="course.name"
                />
                <span class="text-red-500 text-[12px]" v-if="errors.name">{{ errors.name }}</span>
            </div>
            <Button class="cursor-pointer ml-2" type="submit" :disabled="processing"
                >Изменить курс</Button
            >
        </Form>
    </div>
</template>

<script setup>
import { Form } from "@inertiajs/vue3";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";

defineProps({
    course: Object,
});
</script>
