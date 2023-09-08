<template>
    <v-menu bottom offset-y :close-on-content-click="false" :value="show" :close-on-click="false">
        <template v-slot:activator="activator">
            <slot name="activator" v-bind="activator"></slot>
            <!-- <v-btn class="ma-2" v-bind="attrs" @click="show = !show">
                A Menu
            </v-btn> -->
        </template>
        <SearchPacienteV2 @click:close="closeEvent" @selected="handlePaciente">
        </SearchPacienteV2>
    </v-menu>
</template>

<script>
export default {
    data: () => ({
        show: false,
    }),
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

<style></style>
