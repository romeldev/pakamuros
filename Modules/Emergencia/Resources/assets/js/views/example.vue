<template>
    <v-card class="mt-3 pa-3 mx-auto" width="500" outlined  >

        <v-text-field dense outlined
            :label="`Medico ${form.IdMedico||''}`"
            :value="form.Medico"
            hide-details="auto" :error="form.errors.has('IdMedico')"
            :error-messages="form.errors.get('IdMedico')"
            readonly
        >

            <template slot="append-outer">
                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
            </template>
        </v-text-field>
    </v-card>
</template>

<script>

export default {
    components: {
    },

    data() {
        return {
            form: new Form({
                IdMedico: null,
                Medico: null,
            }),
        }
    },

    mounted() {
        // Echo.private("laboratorio").listen(".nuevo-ingreso-triaje", (e) => {
        //     console.log('nuevo-ingreso-triaje', e)
        // })


        Echo.private('auth').listen('.nuevo-triaje', (e) => {
            const data = e.payload
            this.$play('notify');
        })
    },

    methods: {
        handleBuscadorMedico(medico){
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        }
    },
}
</script>
