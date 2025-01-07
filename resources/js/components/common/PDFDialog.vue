<template>
    <v-dialog v-model="dialog" width="80%" scrollable>
        <v-card>
            <v-btn elevation="0" style="height: 24px; width: 24px;" @click="closeForm()" color="error" title="Cerrar" fab dark right top absolute
                class="btn-close">
                <v-icon small>mdi-close</v-icon>
            </v-btn>
            <PDFViewer :url="url" :secondaryToolbar="secondaryToolbar" height="100rem"></PDFViewer>
        </v-card>
    </v-dialog>
</template>
<script>
export default {
    props: {
        height: {
            type: String,
            default: "100rem",
        },
        secondaryToolbar: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            dialog: false,
            url: null,
        }
    },
    methods: {
        openForm(url) {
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
<style lang="css" scoped>
/* .btn-container{
    display: flex;
    flex-direction: row-reverse;
} */
.btn-close {
    /* position: fixed; */
    z-index: 10000;
    top: 4px !important;
    right: 4px !important;
}
</style>
