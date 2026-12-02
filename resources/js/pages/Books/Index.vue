<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { BookOpen, Pencil, Plus, ShieldCheck, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import {
    destroy,
    store,
    update,
} from '@/actions/App/Http/Controllers/BookController';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index as booksIndex } from '@/routes/books';

interface Book {
    id: number;
    title: string;
    author: string;
    isbn: string;
    genre: string;
    published_year: number;
    price: string;
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Books',
                href: booksIndex(),
            },
        ],
    },
});

defineProps<{
    books: Book[];
    canManageBooks: boolean;
}>();

const editingBook = ref<Book | null>(null);
const isEditOpen = ref(false);

const deletingBook = ref<Book | null>(null);
const isDeleteOpen = ref(false);

function openEditModal(book: Book): void {
    editingBook.value = book;
    isEditOpen.value = true;
}

function openDeleteModal(book: Book): void {
    deletingBook.value = book;
    isDeleteOpen.value = true;
}
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <Head title="Books" />

        <!-- Matching Gradient Banner -->
        <div
            class="relative overflow-hidden rounded-2xl border border-indigo-500/20 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-6 text-white shadow-md md:p-7"
        >
            <div
                class="pointer-events-none absolute -top-20 -right-20 size-64 rounded-full bg-white/10 blur-3xl"
            />
            <div
                class="relative flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div class="flex items-start gap-3.5">
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25 backdrop-blur-xs"
                    >
                        <AppLogoIcon class="size-5 text-white" />
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight sm:text-2xl">
                            Books Catalog
                        </h1>
                        <p class="mt-1 text-sm text-indigo-100/90">
                            {{
                                canManageBooks
                                    ? 'Create, view, edit, and delete books stored in the MySQL database.'
                                    : 'Browse books stored in the MySQL database (read-only user access).'
                            }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/25"
                    >
                        <ShieldCheck class="size-3.5" />
                        {{ canManageBooks ? 'Admin Access' : 'Read-Only Access' }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-semibold text-emerald-100 ring-1 ring-emerald-300/30"
                    >
                        <BookOpen class="size-3.5" />
                        {{ books.length }}
                        {{ books.length === 1 ? 'Book' : 'Books' }}
                    </span>
                </div>
            </div>
        </div>

        <Card v-if="canManageBooks" class="border-border/80 shadow-xs">
            <CardHeader>
                <CardTitle>Add a New Book</CardTitle>
                <CardDescription>
                    Fill in the book details below and click Save Book to store
                    it in the database.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <Form
                    v-bind="store.form()"
                    reset-on-success
                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
                    v-slot="{ errors, processing, recentlySuccessful }"
                >
                    <div class="grid gap-2">
                        <Label for="title">Title</Label>
                        <Input
                            id="title"
                            name="title"
                            required
                            placeholder="e.g. Domain-Driven Design"
                        />
                        <InputError :message="errors.title" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="author">Author</Label>
                        <Input
                            id="author"
                            name="author"
                            required
                            placeholder="e.g. Eric Evans"
                        />
                        <InputError :message="errors.author" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="genre">Genre</Label>
                        <Input
                            id="genre"
                            name="genre"
                            required
                            placeholder="e.g. Software Engineering"
                        />
                        <InputError :message="errors.genre" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="isbn">ISBN</Label>
                        <Input
                            id="isbn"
                            name="isbn"
                            required
                            placeholder="e.g. 9780321125217"
                        />
                        <InputError :message="errors.isbn" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="published_year">Published Year</Label>
                        <Input
                            id="published_year"
                            name="published_year"
                            type="number"
                            min="1000"
                            max="9999"
                            required
                            placeholder="e.g. 2003"
                        />
                        <InputError :message="errors.published_year" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="price">Price ($)</Label>
                        <Input
                            id="price"
                            name="price"
                            type="number"
                            step="0.01"
                            min="0"
                            required
                            placeholder="e.g. 54.99"
                        />
                        <InputError :message="errors.price" />
                    </div>

                    <div
                        class="flex items-center gap-4 pt-2 sm:col-span-2 lg:col-span-3"
                    >
                        <Button
                            type="submit"
                            :disabled="processing"
                            data-test="save-book-button"
                        >
                            <Plus class="size-4" />
                            {{ processing ? 'Saving...' : 'Save Book' }}
                        </Button>
                        <span
                            v-if="recentlySuccessful"
                            class="text-sm font-medium text-green-600 dark:text-green-400"
                        >
                            Book saved to database!
                        </span>
                    </div>
                </Form>
            </CardContent>
        </Card>

        <Card class="border-border/80 shadow-xs">
            <CardHeader>
                <CardTitle>All Books</CardTitle>
                <CardDescription>
                    {{
                        canManageBooks
                            ? 'Browse, edit, or delete books in the catalog.'
                            : 'Browse titles, authors, genres, publication years, and pricing.'
                    }}
                </CardDescription>
            </CardHeader>
            <CardContent>
                <div class="overflow-x-auto rounded-lg border border-border">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="border-b border-border bg-muted/50 text-xs font-medium uppercase text-muted-foreground"
                        >
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Title</th>
                                <th class="px-4 py-3">Author</th>
                                <th class="px-4 py-3">Genre</th>
                                <th class="px-4 py-3">ISBN</th>
                                <th class="px-4 py-3">Published</th>
                                <th class="px-4 py-3 text-right">Price</th>
                                <th
                                    v-if="canManageBooks"
                                    class="px-4 py-3 text-right"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr
                                v-for="book in books"
                                :key="book.id"
                                class="transition-colors hover:bg-muted/40"
                            >
                                <td
                                    class="px-4 py-3 font-mono text-xs text-muted-foreground"
                                >
                                    {{ book.id }}
                                </td>
                                <td class="px-4 py-3 font-medium text-foreground">
                                    {{ book.title }}
                                </td>
                                <td class="px-4 py-3 text-muted-foreground">
                                    {{ book.author }}
                                </td>
                                <td class="px-4 py-3">
                                    <Badge variant="outline">
                                        {{ book.genre }}
                                    </Badge>
                                </td>
                                <td
                                    class="px-4 py-3 font-mono text-xs text-muted-foreground"
                                >
                                    {{ book.isbn }}
                                </td>
                                <td class="px-4 py-3 text-muted-foreground">
                                    {{ book.published_year }}
                                </td>
                                <td
                                    class="px-4 py-3 text-right font-medium tabular-nums"
                                >
                                    ${{ Number(book.price).toFixed(2) }}
                                </td>
                                <td
                                    v-if="canManageBooks"
                                    class="px-4 py-3 text-right"
                                >
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            :data-test="`edit-book-${book.id}`"
                                            @click="openEditModal(book)"
                                        >
                                            <Pencil class="size-3.5" />
                                            Edit
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="destructive"
                                            size="sm"
                                            :data-test="`delete-book-${book.id}`"
                                            @click="openDeleteModal(book)"
                                        >
                                            <Trash2 class="size-3.5" />
                                            Delete
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="books.length === 0">
                                <td
                                    :colspan="canManageBooks ? 8 : 7"
                                    class="px-4 py-8 text-center text-muted-foreground"
                                >
                                    No books found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </CardContent>
        </Card>

        <!-- Edit Book Dialog -->
        <Dialog v-if="canManageBooks" v-model:open="isEditOpen">
            <DialogContent class="sm:max-w-lg">
                <Form
                    v-if="editingBook"
                    :key="editingBook.id"
                    v-bind="update.form(editingBook.id)"
                    :options="{ preserveScroll: true }"
                    @success="isEditOpen = false"
                    class="space-y-4"
                    v-slot="{ errors, processing }"
                >
                    <DialogHeader>
                        <DialogTitle>Edit Book</DialogTitle>
                        <DialogDescription>
                            Update the book details and author below, then click
                            Save Changes.
                        </DialogDescription>
                    </DialogHeader>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-2 sm:col-span-2">
                            <Label for="edit-title">Title</Label>
                            <Input
                                id="edit-title"
                                name="title"
                                :default-value="editingBook.title"
                                required
                            />
                            <InputError :message="errors.title" />
                        </div>

                        <div class="grid gap-2 sm:col-span-2">
                            <Label for="edit-author">Author</Label>
                            <Input
                                id="edit-author"
                                name="author"
                                :default-value="editingBook.author"
                                required
                            />
                            <InputError :message="errors.author" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="edit-genre">Genre</Label>
                            <Input
                                id="edit-genre"
                                name="genre"
                                :default-value="editingBook.genre"
                                required
                            />
                            <InputError :message="errors.genre" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="edit-isbn">ISBN</Label>
                            <Input
                                id="edit-isbn"
                                name="isbn"
                                :default-value="editingBook.isbn"
                                required
                            />
                            <InputError :message="errors.isbn" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="edit-published_year"
                                >Published Year</Label
                            >
                            <Input
                                id="edit-published_year"
                                name="published_year"
                                type="number"
                                min="1000"
                                max="9999"
                                :default-value="editingBook.published_year"
                                required
                            />
                            <InputError :message="errors.published_year" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="edit-price">Price ($)</Label>
                            <Input
                                id="edit-price"
                                name="price"
                                type="number"
                                step="0.01"
                                min="0"
                                :default-value="editingBook.price"
                                required
                            />
                            <InputError :message="errors.price" />
                        </div>
                    </div>

                    <DialogFooter class="gap-2">
                        <DialogClose as-child>
                            <Button type="button" variant="secondary">
                                Cancel
                            </Button>
                        </DialogClose>
                        <Button
                            type="submit"
                            :disabled="processing"
                            data-test="confirm-update-book-button"
                        >
                            {{ processing ? 'Updating...' : 'Save Changes' }}
                        </Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>

        <!-- Delete Book Dialog -->
        <Dialog v-if="canManageBooks" v-model:open="isDeleteOpen">
            <DialogContent class="sm:max-w-md">
                <Form
                    v-if="deletingBook"
                    :key="deletingBook.id"
                    v-bind="destroy.form(deletingBook.id)"
                    :options="{ preserveScroll: true }"
                    @success="isDeleteOpen = false"
                    class="space-y-4"
                    v-slot="{ processing }"
                >
                    <DialogHeader>
                        <DialogTitle>Delete Book</DialogTitle>
                        <DialogDescription>
                            Are you sure you want to delete
                            <span class="font-medium text-foreground">
                                "{{ deletingBook.title }}"
                            </span>
                            by {{ deletingBook.author }}? This action cannot be
                            undone.
                        </DialogDescription>
                    </DialogHeader>

                    <DialogFooter class="gap-2">
                        <DialogClose as-child>
                            <Button type="button" variant="secondary">
                                Cancel
                            </Button>
                        </DialogClose>
                        <Button
                            type="submit"
                            variant="destructive"
                            :disabled="processing"
                            data-test="confirm-delete-book-button"
                        >
                            {{ processing ? 'Deleting...' : 'Delete Book' }}
                        </Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>
    </div>
</template>
