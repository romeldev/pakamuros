<template>
    <v-card outlined class="ma-2">
        <v-card-title>HL7 Test</v-card-title>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-text-field label="N°Cuenta" v-model="form.IdCuenta" outlined dense hide-details="auto"
                        v-mask="'#############'" :error-messages="form.errors.get('IdCuenta')"
                        @keydown.enter="findCuenta()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <Message title="ADT" v-model="form.ADT" />
                </v-col>
                <v-col cols="12" sm="6">
                    <v-card outlined>
                        <v-card-title>ORM</v-card-title>
                        <v-card-text>
                            <v-row dense>
                                <v-col cols="12">
                                    <v-autocomplete v-model="form.IdReceta" :items="recetas" hide-details="auto" dense
                                        label="Receta" outlined :error-messages="form.errors.get('IdReceta')"
                                        :loading="form.busy">
                                    </v-autocomplete>
                                </v-col>
                                <v-col cols="12">
                                    <v-autocomplete v-model="form.IdItem" :items="servicios" hide-details="auto" dense
                                        label="Item" outlined :error-messages="form.errors.get('IdItem')"
                                        :loading="form.busy" @change="changeItem()">
                                    </v-autocomplete>
                                </v-col>
                                <v-col cols="12" v-if="hl7Types.length > 0">
                                    <v-autocomplete v-model="form.IdHL7Type" :items="hl7Types" hide-details="auto" dense
                                        label="Grupo Dispositivos" outlined :error-messages="form.errors.get('IdHL7Type')"
                                        :loading="form.busy">
                                    </v-autocomplete>
                                </v-col>
                                <v-col cols="12">
                                    <v-btn block color="primary" @click="generar()" :loading="form.busy">
                                        GENERAR ORM
                                    </v-btn>
                                </v-col>
                                <v-col cols="12">
                                    <Message v-model="form.ORM" />
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import Message from "../Message.vue";
import { mapActions } from "vuex";
export default {
    components: { Message },
    data: () => ({
        form: new Form({
            IdCuenta: null,
            IdReceta: null,
            IdItem: null,
            IdHL7Type: null,
            RecetasServ: [],
            ADT: new Object(),
            ORM: new Object(),
        })
    }),
    computed: {
        recetas() {
            this.form.IdReceta = null;
            if (this.form.RecetasServ.length == 1) {
                this.form.IdReceta = this.form.RecetasServ[0].IdReceta;
            }
            return this.form.RecetasServ.map(receta => {
                return {
                    text: `RECETA N°${receta.IdReceta} - PUNTO CARGA: ${receta.PuntoCarga} - ${receta.Detalles.length} ITEMS`,
                    value: receta.IdReceta,
                    HL7DefaultType: receta.HL7DefaultType
                }
            })
        },
        servicios() {
            if (!this.form.IdReceta) return [];
            let items = [];
            let receta = this.form.RecetasServ.find(receta => receta.IdReceta == this.form.IdReceta);
            if (!receta.Detalles.length == 1) {
                this.form.IdItem = receta.Detalles[0].IdItem;
            }
            receta.Detalles.forEach(det => {
                items.push({
                    value: det.IdItem,
                    text: det.Nombre,
                    IdReceta: receta.IdReceta,
                })
            });
            return items;
        },
        hl7Types() {
            if (!this.form.IdReceta) return [];
            let receta = this.form.RecetasServ.find(receta => receta.IdReceta == this.form.IdReceta);
            if (receta.HL7Types.length == 0) return [];
            console.log(receta.HL7Types)
            return receta.HL7Types.map(hl7 => {
                return {
                    value: hl7.IdHL7Type,
                    text: `(${hl7.IdHL7Type}) ${hl7.Descripcion}`
                }
            });
        }
    },
    methods: {
        ...mapActions({
            fetchCommon: "hl7/config/FETCH_TO_COMMON",
        }),

        async findCuenta() {
            try {
                let params = { IdCuenta: this.form.IdCuenta };
                let { data } = await this.fetchCommon({ service: 'findCuenta', params });
                this.form.fill(data)
            } catch (error) {
                console.log(error)
                this.$toast2('error', error)
            }
        },

        async generar() {
            try {
                let { data } = await this.form.post('/hl7/orm')
                this.form.ORM = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },

        changeItem() {
            this.form.IdHL7Type = null;
            let item = this.recetas.find(item => item.value == this.form.IdReceta);
            if (!this.isNull(item)) {
                this.form.IdHL7Type = item.HL7DefaultType;
            }
        }

    }
}
</script>

<style></style>
