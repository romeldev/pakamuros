<template>
    <v-menu v-model="isOpen" :close-on-content-click="false" :close-on-press-espace="false" :close-on-click="false" :disabled="disabled"
        :nudge-width="120" :max-width="400" offset-y>
        <template v-slot:activator="{ on, attrs }">
            <v-btn v-bind="attrs" v-on="on" icon small>
                <v-icon color="primary" title="CALC FECHA PROBABLE PARTO">mdi-calculator</v-icon>
            </v-btn>
        </template>
        <v-card>
            <v-card-subtitle>
                <v-icon>mdi-calculator</v-icon>
                CALCULAR DATOS GESTACIONALES
                <!-- <v-spacer></v-spacer> -->
                <v-btn dark fab absolute right style="width: 25px; height: 25px; right: 20px; top: 14px;" color="error" @click="close()">
                    <v-icon small>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0 mb-2 mt-n2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="12">
                        <v-select :items="metodos" v-model="form.metodo" label="Método Cálculo" hide-details="auto"
                            dense outlined @change="calcular()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="12">
                        <v-text-field v-model="form.fum" label="F. Última Mestruación" type="date" hide-details="auto" dense
                            :max="$moment().format('YYYY-MM-DD')" required clearable outlined @change="calcular()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="12">
                        <v-text-field v-model="form.fechaProbableParto" background-color="grey lighten-3"
                            label="F. Probable Parto" hide-details="auto" type="date" dense readonly outlined>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-text-field v-model="form.edadGestacionalSemanas" background-color="grey lighten-3"
                            label="Semanas Gestación" hide-details="auto" dense readonly outlined>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-text-field v-model="form.edadGestacionalDias" background-color="grey lighten-3"
                            label="Días Gestación" hide-details="auto" dense readonly outlined>
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <!-- <v-btn color="error" @click="close()" text>Cerrar</v-btn> -->
                <v-spacer></v-spacer>
                <v-btn color="success" @click="save()" dark :disabled="!enableSave">
                    <v-icon>mdi-content-save-outline</v-icon>
                    Guardar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-menu>
</template>

<script>
export default {
    props: {
        disabled: { type: Boolean, default: false },
    },
    data: () => ({
        isOpen: false,
        form: new Form({
            fum: null,
            metodo: 'PINARD',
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
        enableSave() {
            return this.form.fum && this.form.metodo;
        }
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
        },
        close() {
            this.clear();
            this.isOpen = false;
        },
        save() {
            this.$emit('submit', this.form.data());
            this.close();
        },
        calcular() {
            let fum = this.form.fum;
            let metodo = this.form.metodo;
            if (fum && metodo) {
                let diff = this.$moment().diff(fum, 'days');
                this.form.edadGestacionalSemanas = Math.floor(diff / 7);
                this.form.edadGestacionalDias = diff % 7;
                let fpp = null;
                if (metodo == 'NAEGELE') {
                    fpp = this.$moment(fum).add(9, 'months').add(7, 'days').format('YYYY-MM-DD');
                } else if (metodo == 'PINARD') {
                    fpp = this.$moment(fum).add(9, 'months').add(10, 'days').format('YYYY-MM-DD');
                } else if (metodo == 'WAHL') {
                    fpp = this.$moment(fum).add(9, 'months').add(10, 'days').format('YYYY-MM-DD');
                }
                this.form.fechaProbableParto = fpp;
            }
        }
    }

}
</script>
<style lang="css" scoped>
.btn-close {
    z-index: 10000;
    top: 0px !important;
    right: 0px !important;
}
</style>
