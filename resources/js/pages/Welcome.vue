<script lang="ts" setup>
import { index } from '@/actions/App/Http/Controllers/TestController';
import type { PaginationInterface } from '@/types/index';
import type { TestPageProps } from '@/types/pages/test';
import { Link, router } from '@inertiajs/vue3';
import { throttledWatch } from '@vueuse/core';
import { ref } from 'vue';

const props = defineProps<{
    data: PaginationInterface<TestPageProps>;
    search: string;
}>();

const searchQuery = ref(props.search);

throttledWatch(
    searchQuery,
    (newValue) => {
        router.visit(index(), {
            method: 'get',
            data: { search: newValue },
            preserveState: true,
            preserveScroll: true,
        });
    },
    { throttle: 500 },
);
</script>

<template>
    <div class="min-h-screen bg-white p-8 dark:bg-gray-950">
        <div class="mx-auto max-w-4xl">
            <h1 class="mb-8 text-4xl font-bold text-gray-900 dark:text-white">
                Welcome Page
            </h1>

            <div class="mb-6">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search by name or description..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-400"
                />
            </div>

            <div
                class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700"
            >
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr
                            class="border-b border-gray-200 dark:border-gray-700"
                        >
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                            >
                                No
                            </th>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                            >
                                Name
                            </th>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                            >
                                Description
                            </th>
                            <th
                                class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                            >
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-gray-200 dark:divide-gray-700"
                    >
                        <tr
                            v-for="item in data.data"
                            :key="item.id"
                            class="hover:bg-gray-50 dark:hover:bg-gray-800"
                        >
                            <td
                                class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100"
                            >
                                {{ item.id }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100"
                            >
                                {{ item.name }}
                            </td>
                            <td
                                class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"
                            >
                                {{ item.description }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span
                                    :class="[
                                        'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium',
                                        item.status
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                            : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                    ]"
                                >
                                    {{ item.status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="mt-60 flex flex-col items-center justify-between gap-6 sm:flex-row"
            >
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Showing {{ data.from }} to {{ data.to }} of
                    {{ data.total }} results
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-for="link in data.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'rounded border px-4 py-2 text-sm font-medium transition',
                            link.active
                                ? 'border-blue-600 bg-blue-600 text-white'
                                : link.url
                                  ? 'border-gray-300 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800'
                                  : 'cursor-not-allowed border-gray-200 text-gray-400 dark:border-gray-700 dark:text-gray-600',
                        ]"
                        :disabled="!link.url"
                        v-html="link.label"
                    >
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
