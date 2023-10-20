<template>
    <v-autocomplete
        ref="autocomplete"
        :dense="dense"
        :outlined="outlined"
        :label="label"
        :items="printers"
        :value="value"
        @input="$emit('input', $event)"
        :loading="loading"
        hide-details="auto"
        :error="error"
        :error-messages="errorMessages"
        :return-object="returnObject"
        :disabled="disabled"
        :readonly="readonly"
        :placeholder="placeholder"

        item-value="IdImpresora"
    >
        <template v-slot:item="{item}">
            <v-list-item-content>
                <v-list-item-title>{{item.Nombre}}</v-list-item-title>
                <v-list-item-subtitle>{{item.Conexion}}</v-list-item-subtitle>
            </v-list-item-content>

            <v-list-item-action>
                <v-chip x-small :color="item.Online? 'success': 'error'">
                    {{ item.OnlineStatus }}
                </v-chip>
            </v-list-item-action>
        </template>
    </v-autocomplete>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        placeholder: { type: String },
        readonly: { type: Boolean },
        value: { type: undefined },
        label: { type: String },
        returnObject: { type: Boolean },
        dense: { type: Boolean },
        outlined: { type: Boolean },
        disabled: { type: Boolean },
        error: { type: Boolean },
        errorMessages: { type: undefined },
    },

    data() {
        return {
            loading: false,
        }
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
        }),
    },

    methods: {
        initFocus() {
            this.$nextTick(() => {
                this.$refs.input.focus()
            })
        },
    }
}
</script>

<style>

</style>
