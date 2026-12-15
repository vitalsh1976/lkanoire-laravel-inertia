<template>

    <div class="container p-3">
        <h3 class="text-xl">Создание курса</h3>
        <Form action="/admin/courses" method="post" #default="{ errors, processing, clearErrors }">
            <div class="m-2">
                <Input placeholder="Наименование курса" type="text" name="name"  @input="clearErrors('name')" />
                <span class="text-red-500 text-[12px]" v-if="errors.name">{{ errors.name }}</span>
            </div>
            <Button class="cursor-pointer ml-2" type="submit" :disabled="processing">Создать курс</Button>
        </Form>
    </div>
</template>

<script setup>
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Form } from "@inertiajs/vue3";


</script>
