<template>
    <div class="ma-5">
        <Editor
            :options="editorOptions"
            ref="editor"
        ></Editor>
    </div>
</template>

<script>
import '@toast-ui/editor/dist/toastui-editor.css';
import { Editor } from '@toast-ui/vue-editor';


const container = document.createElement('div');
// ...
const button = document.createElement('button');

button.addEventListener('click', () => {
  // ...
  eventEmitter.emit('command', 'color', { selectedColor });
  eventEmitter.emit('closePopup');
});

container.appendChild(button);

export default {

    components: {
        Editor
    },

    data() {
        return {

            editorOptions: {
                toolbarItems: [
                    ['heading', 'bold', 'italic'],
                    ['hr', 'quote'],
                    ['ul', 'ol', 'task', 'indent', 'outdent'],
                    ['table', 'link'],
                    ['scrollSync'],

                    [{
                        name: 'color',
                        tooltip: 'Text color',
                        className: 'some class',
                        popup: {
                            className: 'some class',
                            body: container,
                            style: { width: 'auto' },
                        },
                    }],
                ]
            }
        }
    },

    methods: {
        handleColorChange() {
            const color = prompt('Ingrese el color en formato hexadecimal (#RRGGBB):')
            if (color) {
                this.$refs.editor.invoke('color', color)
            }
        },
    }
}
</script>

<style>

</style>