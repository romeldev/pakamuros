<template>
    <vue-pdf-app :style="`height: ${height}`" :pdf="url" :config="config" :theme="theme">


        <template #viewer-prepend>
            <div class="viewer-prepend">
                prepend
            </div>
        </template>



    </vue-pdf-app>
</template>
<script>
import VuePdfApp from "vue-pdf-app";
import "vue-pdf-app/dist/icons/main.css";
export default {
    components: {
        VuePdfApp
    },
    props: {
        url: {
            type: String,
            required: true,
        },
        theme: {
            type: String,
            default: 'light',
        },
        height: {
            type: String,
            default: '40rem',
        },
        secondaryToolbar: {
            type: Boolean,
            default: false,
        },
    },
    data: () => ({
        dialog: false,
    }),
    computed: {
        config() {
            return {
                secondaryToolbar: this.secondaryToolbar,
                toolbar: {
                    toolbarViewerLeft: false,
                    toolbarViewerRight: false,
                    toolbarViewerMiddle: {
                        zoomOut: true,
                        zoomIn: true,
                        scaleSelectContainer: true,
                    },
                },
                errorWrapper: true,
                scrollVertical: "visible",
                scrollWrapped: "true",
            }
        }
    }
}
</script>
