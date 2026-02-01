<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3'; // Added router for manual calls

// This line connects the Controller's data to this Vue file
const props = defineProps({ 
    todos: Array 
});

const form = useForm({
    task: '',
});

const submit = () => {
    form.post(route('todos.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="My PDG Todos" />
    <AuthenticatedLayout>
        <div class="py-12 max-w-2xl mx-auto">
            <div class="bg-white p-6 shadow rounded-lg">
                <form @submit.prevent="submit" class="flex gap-2 mb-6">
                    <input v-model="form.task" type="text" placeholder="What needs doing?" class="flex-1 border-gray-300 rounded-md">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Add</button>
                </form>

                <ul class="space-y-3">
                    <li v-for="todo in todos" :key="todo.id" class="flex items-center justify-between p-3 border-b">
                        <span :class="{ 'line-through text-gray-400': todo.is_completed }">
                            {{ todo.task }}
                        </span>
                        <div class="flex gap-2">
                            <button @click="$inertia.patch(route('todos.update', todo.id))" class="text-sm text-green-600">✓</button>
                            <button @click="$inertia.delete(route('todos.destroy', todo.id))" class="text-sm text-red-600">✕</button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </AuthenticatedLayout>
</template>