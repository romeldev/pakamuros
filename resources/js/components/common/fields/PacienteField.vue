<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="{}">
            <v-text-field hide-details dense outlined label="#HC" v-mask="'############'" v-model="valueCmp"
                :clearable="clearable" :readonly="readonly" append-icon="mdi-account-search-outline"
                clear-icon="mdi-close-circle" @click:append="openEvent()" @change="$emit('change')"
                @keydown.enter="$emit('keydown:enter')" @click:clear="$emit('click:clear')">
            </v-text-field>
        </template>
        <SearchPacienteV2 @click:close="closeEvent" @selected="handlePaciente" :returnObject="returnObject" />
    </v-menu>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: { type: [String, Number, Object] },
        clearable: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        enterEvent: { type: Function },
        returnObject: { type: Boolean, default: false },
    },
    data: () => ({
        show: false,
    }),
    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
    methods: {
        openEvent() {
            this.show = true;
        },
        closeEvent() {
            this.$emit("click:close");
            this.show = false;
        },
        handlePaciente(data) {
            this.valueCmp = data;
            this.$emit('change')
            this.show = false;
        },
    },
}
</script>
