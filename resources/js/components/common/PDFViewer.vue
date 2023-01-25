<template>
    <v-dialog
        v-model="dialog"
        width="80%"
    >
        <v-card>
            <!-- <v-card-text class="px-0"> -->
                <vue-pdf-app style="height: 90vh"
                    :pdf="url"
                    :config="config"
                    theme="light"
                ></vue-pdf-app>

                <v-fab-transition>
                    <v-btn
                        color="error"
                        fab
                        small
                        dark
                        bottom
                        right
                        absolute
                        style="margin-bottom: 30px; margin-right: 10px"
                        @click="closeForm()"
                    >
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-fab-transition>

            <!-- </v-card-text> -->

        </v-card>
    </v-dialog>
</template>

<script>
import VuePdfApp from "vue-pdf-app";
// import this to use default icons for buttons
import "vue-pdf-app/dist/icons/main.css";

export default {

    props: [ 'title' ],

    components: {
        VuePdfApp
    },

    data() {
        return {
            dialog: false,
            url: null,

            config: {
                secondaryToolbar: false,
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
            },
        }
    },

    computed: {
        _title() {
            return this.title?? 'Visor PDF'
        }
    },

    methods: {
        openForm( url ) {
            this.url = url
            this.dialog = true
        },

        closeForm() {
            this.url = null
            this.dialog = false
        }
    }

}
</script>

<style>

</style>
