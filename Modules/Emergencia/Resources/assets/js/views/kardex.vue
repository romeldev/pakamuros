<template>
    <div style="margin-top: 30px">

        <v-btn class="emergencia">
            emergencia
        </v-btn>

        <v-btn class="externa">
            externa
        </v-btn>

        <v-btn class="enfermeria">
            enfermeria
        </v-btn>

        <v-btn color="hospitalizacion">
            hospitalizacion
        </v-btn>

         <p class="error--emergencia">Este es un mensaje de emergencia.</p>


        <table style="width: 100%" border="1">
            <thead>
                <tr>
                    <td>Indicaciones</td>
                    <td>Dosis</td>
                    <td>Via</td>
                    <td>Frecuencia</td>
                    <td
                        v-for="(dia, index) in dias"
                        :key="index"
                        class="text-center"
                    >
                        <div style="background:none" class="d-flex">
                            <span style="width: 100%">
                                {{ dia.fecha | moment('DD-MM-YY') }}
                            </span>

                            <button style="border-left: 1px solid black; width: 30px;" title="Agregar nuevo administracion">
                                <v-icon small>mdi-plus</v-icon>
                            </button>
                        </div>
                    </td>
                </tr>
            </thead>

            <tbody>
                <tr v-for="(item, key) in medicamentos" :key="key">
                    <td>{{item.Nombre}}</td>
                    <td>{{item.Dosis}}</td>
                    <td>{{item.Via}}</td>
                    <td>{{item.Frecuencia}}</td>

                    <td
                        v-for="(dia, index) in item.dias"
                        :key="index"
                        class="text-center"
                    >
                        <textarea rows="1"></textarea>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script>
export default {
    data() {
        return {
            dias: [],

            medicamentos: [
                { Nombre: 'Amoxicilina 500 mg', Via: 'Oral', Dosis: 2, Frecuencia: 'Cada 8 horas', dias: [] },
                { Nombre: 'Diclofenaco 200 mg', Via: 'Intramuscular', Dosis: 1, Frecuencia: 'Cada 8 horas', dias: [] },
                { Nombre: 'Clorfenamina 10 mg', Via: 'Venosa', Dosis: 2, Frecuencia: 'Cada 8 horas', dias: [] },
            ]
        }
    },

    mounted() {
        console.log(this.$store)
        this.$store.dispatch('SHOW_SUCCESS', 'Hola mundo');
    },

    methods: {
        addDia() {
            let newDate = this.dias.length > 0 ? this.$moment(this.dias[this.dias.length - 1].fecha).add(1, 'days') : this.$moment()
            this.dias.push({
                fecha: newDate,
            })

            this.medicamentos.map(item => {
                item.dias.push({
                    fecha: newDate,
                })
            })
        },
    },
}
</script>

<style>



</style>
