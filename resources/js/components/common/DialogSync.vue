<template>
    <v-dialog v-model="isOpen" persistent :width="width">
        <v-card>
            <v-card-title>
                {{ title }}
            </v-card-title>
            <v-card-text>
                <!-- <v-text-field v-model="value" /> -->
                <slot :value="value"></slot>
            </v-card-text>
            <v-card-actions>
                <v-btn color="error" @click="close">Cancelar</v-btn>
                <v-btn color="success" @click="confirm">Confirmar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        title: { type: String, default: 'Dialog' },
        width: { type: undefined },
    },

    data() {
        return {
            value: {},
            isOpen: false,
            resolve: null,
            reject: null,
        }
    },

    methods: {

        open() {
            this.isOpen = true;
            return new Promise((resolve, reject) => {
                this.resolve = resolve
                this.reject = reject
            });
        },

        close() {
            this.isOpen = false
            this.resolve(false)
            // this.reject(new Error('Cancelado'))
        },

        confirm() {
            this.isOpen = false
            this.resolve(this.value)
            // this.resolve(this.value)
        },
    },

}
</script>
