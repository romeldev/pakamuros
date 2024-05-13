<template>
    <v-menu v-model="isOpen" :close-on-content-click="false" :nudge-width="100" offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn v-bind="attrs" v-on="on" icon small>
                <v-icon color="primary" title="CALC FECHA PROBABLE PARTO">mdi-calculator</v-icon>
            </v-btn>
        </template>
        <v-card>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12" sm="4">
                        <v-select :items="metodos" v-model="form.metodo" label="F.Probable Parto" hide-details="auto"
                            dense readonly outlined @change="calcular()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-text-field v-model="form.fum" label="F. Ultima Regla" type="date" hide-details="auto" dense
                            :max="$moment().format('YYYY-MM-DD')" required outlined @change="calcular()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-text-field v-model="form.edadGestacionalSemanas" label="F.Probable Parto" hide-details="auto"
                            dense readonly outlined>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field v-model="form.edadGestacionalSemanas" label="Semanas Gestación" hide-details="auto"
                            dense readonly outlined>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field v-model="form.edadGestacionalDias" label="Dias Gestación" hide-details="auto" dense
                            readonly outlined>
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-menu>
</template>

<script>
export default {
    data: () => ({
        isOpen: false,
        form: new Form({
            fum: null,
            metodo: 'WAHL',
            fechaProbableParto: null,
            edadGestacionalSemanas: 0,
            edadGestacionalDias: 0,

        }),
        metodos: [
            { text: 'Regla de Naegele', value: 'NAEGELE' },
            { text: 'Regla de Pinard', value: 'PINARD' },
            { text: 'Regla de Wahl', value: 'WAHL' },
        ],
    }),
    computed: {
        _diffDias() {
            return this.form.date ? this.$moment().diff(this.form.date, 'days') : 0
        },
        edadGestacionalSemanas() {
            return Math.floor(this._diffDias / 7)
        },
        edadGestacionalDias() {
            return this._diffDias % 7
        },
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
        },
    }

}
</script>

<style></style>
