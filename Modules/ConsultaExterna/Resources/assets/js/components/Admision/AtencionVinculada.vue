<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>ATENCIÓN VINCULADA</b>
            <v-btn color="info" x-small
                @click="buscarReceta('ver')"
                v-if="action !='create' && form.IdRecetaV"
            >
                <v-icon small>mdi-table-eye</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>
        <v-card-text class="pa-0">
            <v-tabs background-color="#0c3d5b" dark class="ma-0"
                v-model="tab"
                align-tabs="center"
                >
                <v-tab>Orden</v-tab>
                <v-tab>Diagnósticos</v-tab>
                <v-tab>Procedimientos</v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab" class="pa-3 pt-0">
                <v-tab-item>
                    <v-row class="mt-2">
                        <v-col cols="12" class="pb-0">
                            <label>
                                <input type="checkbox"
                                @change="OrdenExterna"
                                :disabled="action !='create'"
                                v-model="form.OrdenExterna"  />
                                Con orden externa
                            </label>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="N° Orden"
                                v-model="form.IdRecetaV"
                                hide-details="auto"
                                :error="form.errors.has('IdRecetaV')"
                                :error-messages="form.errors.get('IdRecetaV')"
                                type="number"
                                min="1"
                                :disabled="action !='create' || form.OrdenExterna"
                                @keyup.enter="buscarReceta('validar')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" v-if="form.SincronizaLab == '1'">
                            <v-autocomplete  dense outlined clearable
                                :disabled="action !='create'"
                                :items="meta.empleados"
                                label="Usuario Toma Prueba"
                                v-model="form.IdEmpleadoPrueba"
                                hide-details="auto"
                                :error="form.errors.has('IdEmpleadoPrueba')"
                                :error-messages="form.errors.get('IdEmpleadoPrueba')"
                            ></v-autocomplete >
                        </v-col>
                        <v-col cols="12" v-if="form.SincronizaLab == '1'">
                            <label class="grey--text">Es programa </label>
                            <v-radio-group
                                :disabled="action !='create'"
                                class="mt-0"
                                v-model="form.EsPrograma"
                                row
                                >
                                <v-radio
                                    label="Si"
                                    value="1"
                                    >
                                </v-radio>
                                <v-radio
                                    label="No"
                                    value="0"
                                ></v-radio>
                            </v-radio-group>
                        </v-col>
                    </v-row>
                </v-tab-item>

                <v-tab-item>

                    <v-row class="mt-1">
                        <!-- DIAGNOSTICOS -->
                        <v-col cols="12" sm="12">
                            <SelectDx
                                ref="SelectDx"
                                :IdFuenteFinanciamiento="form.IdFuenteFinanciamiento"
                                @change="changeDiagnostico"
                                return-object
                                :disabled="action !='create'"
                            />
                            <error-message class="ml-2" :message="this.form.errors.get('Diagnosticos')"></error-message>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table disable-sort disable-filtering hide-default-footer
                                v-if="form.Diagnosticos.length > 0"
                                :headers="headersDx" dense
                                :items="form.Diagnosticos"
                                :items-per-page="20"
                                class="rounded elevation-2">

                                <template v-slot:[`item.Nombre`]="{ item }">
                                    <span>{{ item.Nombre.substring(0, 70) | capitalize }}</span>
                                </template>
                                <template v-slot:[`item.IdSubClasificacionDx`]="{ item, index }" >
                                    <select
                                        :disabled="action !='create'"
                                        v-model="item.IdSubClasificacionDx"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Diagnosticos.${index}.IdSubClasificacionDx`)
                                        }"
                                    >
                                        <option
                                            v-for="(x, key) in meta.subClasificacionDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)"
                                            :key="key"
                                            :value="x.value"
                                        >
                                            {{ x.text }}
                                        </option>
                                    </select>
                                </template>

                                <template v-if="action =='create'" v-slot:[`item.delete`]="{ item }">
                                    <v-btn icon x-small @click="removeDxProc(item,'Dx')">
                                        <v-icon color="red" small>mdi-delete</v-icon>
                                    </v-btn>
                                </template>

                            </v-data-table>
                        </v-col>
                    </v-row>

                </v-tab-item>

                <v-tab-item>
                    <v-row class="mt-1">
                        <!-- PROCEDIMIENTOS -->
                        <v-col cols="12" sm="12">
                            <SelectProcedimiento label="Procedimiento"
                            v-if="form.IdTipoFinanciamiento && form.IdServicioIngreso"
                                ref="SelectProcedimiento"
                                :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                :IdServicioIngreso="form.IdServicioIngreso"
                                @change="changeProcedimiento"
                                return-object
                                :disabled="action !='create'"
                            />
                            <error-message class="ml-2" :message="this.form.errors.get('Procedimientos')"></error-message>
                        </v-col>
                        <v-col cols="12">
                            <v-data-table disable-sort disable-filtering hide-default-footer
                                v-if="form.Procedimientos.length > 0"
                                :headers="headersProc" dense
                                :items="form.Procedimientos"
                                :items-per-page="20"
                                class="rounded elevation-2">

                                <template v-slot:[`item.Nombre`]="{ item }">
                                    <span>{{ item.Nombre.substring(0, 50) | capitalize }}</span>
                                </template>
                                <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                                    <select
                                        v-model="item.IdDiagnostico"
                                        :disabled="action !='create'"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Procedimientos.${index}.IdDiagnostico`)
                                        }"
                                    >
                                        <option
                                            v-for="(x, key) in form.Diagnosticos"
                                            :key="key"
                                            :value="x.IdDiagnostico"
                                        >
                                            {{ x.Nombre }}
                                        </option>
                                    </select>
                                </template>

                                <template v-slot:[`item.Cantidad`]="{ item, index }" >
                                    <input
                                        v-model="item.Cantidad"
                                        :readonly="action !='create'"
                                        :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Procedimientos.${index}.Cantidad`)
                                        }"
                                    >
                                    </input>
                                </template>

                                <template v-if="action =='create'" v-slot:[`item.delete`]="{ item }">
                                    <v-btn icon x-small @click="removeDxProc(item,'Proc')">
                                        <v-icon color="red" small>mdi-delete</v-icon>
                                    </v-btn>
                                </template>

                            </v-data-table>
                        </v-col>
                    </v-row>
                </v-tab-item>

            </v-tabs-items>

        </v-card-text>
    </v-card>
</template>

<script>

import { mapState } from 'vuex';
export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
        }),

        esDeNuestroEstab() {
            return this.info.CodigoEstab == this.config.CodigoEstablecimiento

        }
    },
}
</script>

<style>

</style>