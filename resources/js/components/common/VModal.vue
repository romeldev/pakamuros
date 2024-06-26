<template>
    <v-dialog
        v-model="dialog"
        :persistent="_persistent"
        :scrollable="_scrollable"
        :width="_width"
    >
        <v-card>
            <v-card-title>
                <v-icon left v-if="_icon" :color="iconColor">{{ _icon }}</v-icon>
                {{ _title }}
            </v-card-title>
            <v-card-text class="pt-1 pb-0">
                <slot :data="payload">
                    <p>{{ payload?.message || 'null' }}</p>
                </slot>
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
        width: { type: undefined, default: 360 },

        persistent: { type: Boolean, default: true },
        scrollable: { type: Boolean, default: true },
        iconColor: { type: String, default: null },
    },

    data() {
        return {
            dialog: false,
            payload: null,
            config: null,
        }
    },


    computed: {
        _persistent() {
            return this.config?.persistent || this.persistent
        },
        _scrollable() {
            return this.config?.scrollable || this.scrollable
        },
        _width() {
            return this.config?.width || this.width
        },
        _icon() {
            return this.config?.icon || this.icon
        },
        _title() {
            return this.config?.title || this.title
        },
        _iconColor() {
            return this.config?.iconColor || this.iconColor
        },
    },

    methods: {
        clickCancel() {
            this.$emit('click:cancel', {payload: this.payload})
            this.close()
        },

        clickAccept() {
            this.$emit('click:accept', {payload: this.payload})
            this.close()
        },

        open(payload=null, config=null) {

            if(config) {
                if(typeof config !== 'object') {
                    throw new Error('config debe ser un objeto')
                }else {
                    this.config = config
                }
            }

            this.payload = payload
            this.dialog = true
        },

        close() {
            this.config = null
            this.payload = null
            this.dialog = false
        },
    }
}
</script>

<style>

</style>
