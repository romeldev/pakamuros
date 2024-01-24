<template>

    <v-row>
        <v-col cols="12" sm="6">
            paciente...
        </v-col>
        <v-col cols="12" sm="6">
            <v-row>
                <v-col cols="12">
                    <v-select dense outlined
                        :items="meta.items"
                        label="Servicio de origen"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                    ></v-select>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete dense outlined
                        :items="_especialidades"
                        label="Especialidad"
                        v-model="form.IdEspecialidad"
                        hide-details="auto"
                        :error="form.errors.has('IdEspecialidad')"
                        :error-messages="form.errors.get('IdEspecialidad')"
                    ></v-autocomplete>
                </v-col>
            </v-row>
        </v-col>
    </v-row>
    
</template>

<script>

export default {
    props: {
        meta: { type: Object },
        form: { type: Object },
    },

    computed: {
        _especialidades() {
            return this.meta.especialidades.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        }
    }
}
</script>

<style>

</style>