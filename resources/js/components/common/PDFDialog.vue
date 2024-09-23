<template>
    <v-dialog v-model="dialog" width="80%" scrollable>
        <v-card>
            <v-btn elevation="0" small @click="closeForm()" color="error" title="Cerrar" fab right top absolute
                class="btn-close">
                <v-icon color="white">mdi-close</v-icon>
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
    top: 0px !important;
    right: 0px !important;
}
</style>
