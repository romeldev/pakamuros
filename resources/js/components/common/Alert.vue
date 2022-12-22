<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        :width="width"
    >
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <p>{{ message }}</p>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text @click="clickCancel()">Cancelar</v-btn>
                <v-btn text color="primary" @click="clickAccept()">Aceptar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        icon: { type: String, default: 'mdi-alert-circle-outline' },
        title: { type: String, default: 'Alerta' },
        message: { type: String, },
        type: { type: String, },
        width: { type: Number, default: 360 },
        closeOnAction: { type: Boolean },
    },

    data() {
        return {
            dialog: false,
            payload: null,
        }
    },

    methods: {
        clickCancel() {
            this.$emit('click:cancelar', {payload: this.payload})
            if(this.closeOnAction) this.close()
        },

        clickAccept() {
            this.$emit('click:accept', {payload: this.payload})
            if(this.closeOnAction) this.close()
        },

        open({ payload }) {
            this.payload = payload
            this.dialog = true
        },

        close() {
            this.payload = null
            this.dialog = false
        },
    }
}
</script>

<style>

</style>
