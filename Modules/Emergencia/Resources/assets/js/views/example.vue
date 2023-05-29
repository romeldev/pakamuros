<template>
    <v-row class="mt-5">
        <v-col cols="12" sm="6">
            <v-textarea dense outlined
                rows="5"
                label="Descripcion"
                v-model="descripcion"
                hide-details="auto"
                :error="true"
                :error-messages="`el campo es requerido asdf asd fa sdfa sd fas fd asd fas df sad f sadf ads fa dsf asd fa sdf as dfa sdf asd fas df sadf`"
            ></v-textarea>
        </v-col>
        <v-col cols="12" sm="6">
            <v-textarea-list
                v-model="descripcion"
                :readonly="false"
                firstword="Dieta: "
                :error="true"
                :error-messages="`el campo es requerido asdf asd fa sdfa sd fas fd asd fas df sad f sadf ads fa dsf asd fa sdf as dfa sdf asd fas df sadf`"
            ></v-textarea-list>
        </v-col>
    </v-row>
</template>

<script>
export default {
    data() {
        return {
            descripcion: null,
        }
    },

    mounted() {
        console.log(this.$user().medico)
    }
}
</script>

<style>

</style>
