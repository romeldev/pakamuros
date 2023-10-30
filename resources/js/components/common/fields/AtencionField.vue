<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="activator">
            <v-text-field label="#CUENTA" v-mask="'############'" v-model="valueCmp" hide-details dense outlined
                :clearable="clearable" append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                @click:append="openEvent()" @change="$emit('change')">
            </v-text-field>
        </template>
        <SearchAtencionV2 @click:close="closeEvent" @selected="handlePaciente">
        </SearchAtencionV2>
    </v-menu>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        value: {
            type: [String, Number],
        },
        clearable: {
            type: Boolean,
            default: false,
        },
        enterEvent: {
            type: Function,
        }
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
            this.$emit("selected", data);
            this.show = false;
        },
    },
}
</script>
