<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { Editor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import Highlight from '@tiptap/extension-highlight';
import Link from '@tiptap/extension-link';
import ImageExtension from '@tiptap/extension-image';
import TaskList from '@tiptap/extension-task-list';
import TaskItem from '@tiptap/extension-task-item';
import { Table } from '@tiptap/extension-table';
import TableRow from '@tiptap/extension-table-row';
import TableCell from '@tiptap/extension-table-cell';
import TableHeader from '@tiptap/extension-table-header';
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight';
import Placeholder from '@tiptap/extension-placeholder';
import CharacterCount from '@tiptap/extension-character-count';
import { createLowlight, common } from 'lowlight';
import axios from 'axios';

const props = defineProps({
    modelValue: {
        type: Object,
        default: null,
    },
    placeholder: {
        type: String,
        default: 'Начните писать статью…',
    },
});

const emit = defineEmits(['update:modelValue']);

const lowlight = createLowlight(common);
const uploading = ref(false);
const imageInput = ref(null);

const editor = new Editor({
    content: props.modelValue ?? '',
    extensions: [
        StarterKit.configure({ codeBlock: false }),
        Underline,
        TextAlign.configure({ types: ['heading', 'paragraph'] }),
        Highlight.configure({ multicolor: false }),
        Link.configure({ openOnClick: false, autolink: true }),
        ImageExtension.configure({ inline: false }),
        TaskList,
        TaskItem.configure({ nested: true }),
        Table.configure({ resizable: true }),
        TableRow,
        TableCell,
        TableHeader,
        CodeBlockLowlight.configure({ lowlight }),
        Placeholder.configure({ placeholder: props.placeholder }),
        CharacterCount,
    ],
    editorProps: {
        attributes: {
            class: 'tiptap-content min-h-[16rem] px-4 py-3 focus:outline-none',
        },
    },
    onUpdate: ({ editor: instance }) => {
        emit('update:modelValue', instance.getJSON());
    },
});

onBeforeUnmount(() => editor.destroy());

const isActive = (name, attrs) => editor.isActive(name, attrs);

const setLink = () => {
    const previous = editor.getAttributes('link').href;
    const url = window.prompt('Адрес ссылки', previous ?? 'https://');

    if (url === null) {
        return;
    }

    if (url === '') {
        editor.chain().focus().extendMarkRange('link').unsetLink().run();
        return;
    }

    editor.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
};

const triggerImagePicker = () => imageInput.value?.click();

const onImageSelected = async (event) => {
    const file = event.target.files?.[0];
    event.target.value = '';

    if (!file) {
        return;
    }

    uploading.value = true;

    try {
        const formData = new FormData();
        formData.append('image', file);

        const { data } = await axios.post(route('editor.uploads.store'), formData);

        editor.chain().focus().setImage({ src: data.url }).run();
    } finally {
        uploading.value = false;
    }
};

const insertTable = () => editor.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run();
</script>

<template>
    <div class="overflow-hidden rounded-md border border-gray-300 shadow-sm">
        <div class="flex flex-wrap items-center gap-1 border-b border-gray-200 bg-gray-50 p-2">
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('bold') }" @click="editor.chain().focus().toggleBold().run()" title="Жирный"><strong>B</strong></button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('italic') }" @click="editor.chain().focus().toggleItalic().run()" title="Курсив"><em>I</em></button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('underline') }" @click="editor.chain().focus().toggleUnderline().run()" title="Подчёркнутый"><span class="underline">U</span></button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('strike') }" @click="editor.chain().focus().toggleStrike().run()" title="Зачёркнутый"><span class="line-through">S</span></button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('highlight') }" @click="editor.chain().focus().toggleHighlight().run()" title="Выделение">H</button>

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('heading', { level: 1 }) }" @click="editor.chain().focus().toggleHeading({ level: 1 }).run()" title="Заголовок 1">H1</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('heading', { level: 2 }) }" @click="editor.chain().focus().toggleHeading({ level: 2 }).run()" title="Заголовок 2">H2</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('heading', { level: 3 }) }" @click="editor.chain().focus().toggleHeading({ level: 3 }).run()" title="Заголовок 3">H3</button>

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('bulletList') }" @click="editor.chain().focus().toggleBulletList().run()" title="Маркированный список">• ‒</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('orderedList') }" @click="editor.chain().focus().toggleOrderedList().run()" title="Нумерованный список">1.</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('taskList') }" @click="editor.chain().focus().toggleTaskList().run()" title="Список задач">☑</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('blockquote') }" @click="editor.chain().focus().toggleBlockquote().run()" title="Цитата">❝</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('codeBlock') }" @click="editor.chain().focus().toggleCodeBlock().run()" title="Блок кода">&lt;/&gt;</button>
            <button type="button" class="toolbar-btn" @click="editor.chain().focus().setHorizontalRule().run()" title="Горизонтальная линия">―</button>

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive({ textAlign: 'left' }) }" @click="editor.chain().focus().setTextAlign('left').run()" title="По левому краю">⟸</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive({ textAlign: 'center' }) }" @click="editor.chain().focus().setTextAlign('center').run()" title="По центру">⟺</button>
            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive({ textAlign: 'right' }) }" @click="editor.chain().focus().setTextAlign('right').run()" title="По правому краю">⟹</button>

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" :class="{ 'is-active': isActive('link') }" @click="setLink" title="Ссылка">🔗</button>
            <button type="button" class="toolbar-btn" :disabled="uploading" @click="triggerImagePicker" title="Вставить изображение">{{ uploading ? '…' : '🖼' }}</button>
            <input ref="imageInput" type="file" accept="image/*" class="hidden" @change="onImageSelected" />

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" @click="insertTable" title="Вставить таблицу">⊞</button>
            <button type="button" class="toolbar-btn" @click="editor.chain().focus().addColumnAfter().run()" title="Добавить столбец">+col</button>
            <button type="button" class="toolbar-btn" @click="editor.chain().focus().addRowAfter().run()" title="Добавить строку">+row</button>
            <button type="button" class="toolbar-btn" @click="editor.chain().focus().deleteTable().run()" title="Удалить таблицу">del tbl</button>

            <span class="toolbar-sep" />

            <button type="button" class="toolbar-btn" @click="editor.chain().focus().undo().run()" title="Отменить">↶</button>
            <button type="button" class="toolbar-btn" @click="editor.chain().focus().redo().run()" title="Повторить">↷</button>
        </div>

        <EditorContent :editor="editor" />

        <div class="flex justify-end gap-4 border-t border-gray-200 bg-gray-50 px-4 py-1.5 text-xs text-gray-500">
            <span>{{ editor.storage.characterCount.characters() }} симв.</span>
            <span>{{ editor.storage.characterCount.words() }} слов</span>
        </div>
    </div>
</template>

<style>
.toolbar-btn {
    @apply flex h-8 min-w-8 items-center justify-center rounded px-2 text-sm text-gray-700 hover:bg-gray-200 disabled:cursor-not-allowed disabled:opacity-50;
}
.toolbar-btn.is-active {
    @apply bg-indigo-100 text-indigo-700;
}
.toolbar-sep {
    @apply mx-1 h-6 w-px bg-gray-300;
}

.tiptap-content :is(h1, h2, h3) {
    font-weight: 600;
    line-height: 1.3;
    margin: 1rem 0 0.5rem;
}
.tiptap-content h1 {
    font-size: 1.5rem;
}
.tiptap-content h2 {
    font-size: 1.25rem;
}
.tiptap-content h3 {
    font-size: 1.1rem;
}
.tiptap-content p {
    margin: 0.5rem 0;
}
.tiptap-content ul,
.tiptap-content ol {
    margin: 0.5rem 0;
    padding-left: 1.5rem;
}
.tiptap-content ul {
    list-style: disc;
}
.tiptap-content ol {
    list-style: decimal;
}
.tiptap-content img {
    max-width: 100%;
    border-radius: 0.375rem;
}
.tiptap-content p.is-editor-empty:first-child::before {
    content: attr(data-placeholder);
    float: left;
    height: 0;
    pointer-events: none;
    @apply text-gray-400;
}
.tiptap-content ul[data-type='taskList'] {
    list-style: none;
    padding-left: 0;
}
.tiptap-content ul[data-type='taskList'] li {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
}
.tiptap-content table {
    border-collapse: collapse;
    width: 100%;
}
.tiptap-content table td,
.tiptap-content table th {
    border: 1px solid #d1d5db;
    padding: 0.35rem 0.5rem;
}
.tiptap-content table th {
    background-color: #f3f4f6;
}
.tiptap-content pre {
    background: #1f2937;
    color: #e5e7eb;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    overflow-x: auto;
}
.tiptap-content blockquote {
    border-left: 3px solid #d1d5db;
    padding-left: 1rem;
    color: #4b5563;
}
</style>
