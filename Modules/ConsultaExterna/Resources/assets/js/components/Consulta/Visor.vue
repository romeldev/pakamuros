<template>
    <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
       

            <v-card-text class="pt-3 pa-0">
                <v-tabs v-model="tab" background-color="#fcb32c" dark class="pa-0">
                    <!-- Tab 1: Resumen -->
                    <v-tab>
                        <div class="d-flex align-center">
                            <span>Resumen</span>
                        </div>
                    </v-tab>
                    <!-- Tab 2: Atención -->
                    <v-tab>
                        <div class="d-flex align-center">
                            <span>Atención</span>
                        </div>
                    </v-tab>
                    <!-- Tab 3: ID, FECHA CREACIÓN, TIEMPO RESTANTE -->
                    <v-tab>
                        <div class="d-flex  ">
                            <!-- Uso de `dynamicTabTitle` sin paréntesis para que Vue lo trate como computed -->
                            <span v-html="dynamicTabContent" class="no-wrap align-left"></span>
                        </div>
                    </v-tab>
                </v-tabs>
         
                <!-- Contenido de las pestañas -->
                <v-tabs-items v-model="tab">
                    <!-- Contenido Tab 1: Resumen -->
                    <v-tab-item>
                        <v-card-text class="pl-0">
                   
                            <v-card  class="ma-4">
                                <!-- Tabs -->
                                <v-tabs v-model="tabtres">
                                  <v-tab>SERVICIOS</v-tab>
                                  <v-tab>DIAGNOSTICOS </v-tab>
                                  <v-tab>ANTECEDENTES</v-tab>
                                </v-tabs>
                                <!-- Tabs Content -->
                                <v-tabs-items v-model="tabtres">
                                  <v-tab-item>
                                    <v-card-text>
                                        <v-col cols="12" > 
                                            <!-- <v-expansion-panels> -->
                                                <template >
                                                    <v-card >
                                                        <v-list-item v-for="(entry, index) in apiAtencionData" :key="entry.id">
                                                            <v-list-item-content>
                                                                <v-list-item-title  class="d-flex">
                                                                    <strong> {{ entry.servicios }}</strong>
                                                                    <v-spacer></v-spacer>
                                                                    <v-chip    x-small  dark color="purple lighten-3" >{{ entry.nombre_establecimiento }}</v-chip>
                                                                </v-list-item-title>
                                                                <v-list-item-subtitle class="text--primary">
                                                                    {{ entry.fecha_hora }}
                                                                </v-list-item-subtitle>
                                                                <v-list-item-subtitle>
                                                                    
                                                                </v-list-item-subtitle>
                                                            </v-list-item-content>
                                                        </v-list-item>
                                                    </v-card>
                                                    <v-divider  class="ma-0"></v-divider>
                                                </template>
                                            <!-- </v-expansion-panels> -->
                                        </v-col>
                                    </v-card-text>
                                  </v-tab-item>
                                  <v-tab-item>
                                    <v-card-text>
                                  
                                                <table  v-for="(entry5, index) in apiAtencionData" :key="entry5.id" class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                        <tr 
                                                            style="background-color: #f1f1f1">
                                                            <th style="width: 10%;">CÓDIGO</th>
                                                            <th style="width: 60%;">NOMBRE</th>
                                                            <th style="width: 30%;">TIPO DX</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="diagnostico in entry5.diagnosticos" :key="diagnostico.id" style="font-size: .83rem">
                                                            <td> <v-chip x-small class="success" oulined>{{diagnostico.ciex_codigo}}</v-chip></td>
                                                            <td> {{ diagnostico.ciex_nombre }}</td>
                                                            <td> {{ diagnostico.tipo }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                    
                                    </v-card-text>
                                  </v-tab-item>
                                  <!-- <v-tab-item>
                                    <v-card-text>
                                            <table class="table table-sm" style="font-size: .68rem">
                                                <tbody>
                                                    <tr v-for="(entry, index) in apiAtencionData" :key="entry.id"
                                                        class="custom-list-item">
                                                        <td>
                                                            <div class="d-flex align-center">
                                                                <v-icon small class="mr-1">mdi-circle</v-icon>
                                                        <td v-for="procedimiento in entry.procedimientos"
                                                            :key="procedimiento.id">
                                                            {{ procedimiento.cpms_nombre }}
                                                        </td>
                                                        </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                    </v-card-text>
                                  </v-tab-item> -->
                                 
                                </v-tabs-items>
                              </v-card>
               
                            <!-- <v-row> -->
                                <!-- <v-col cols="12" sm="4"> 
                                    <v-expansion-panels>
                                        <v-expansion-panel>
                                            <v-expansion-panel-header>
                                                <v-row class="pt-1">
                                                    <v-col cols="12">
                                                        <strong> SERVICIOS</strong>
                                                    </v-col>
                                                </v-row>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                    <template >
                                                        <v-card >
                                                            <v-list-item v-for="(entry, index) in apiAtencionData" :key="entry.id"
                                                      
                                                            >
                                                                <v-list-item-content>
                                                                    <v-list-item-title  class="d-flex">
                                                                        <strong> {{ entry.servicios }}</strong>
                                                                        <v-spacer></v-spacer>
                                                                        <v-chip    x-small  dark color="purple lighten-3" >{{ entry.nombre_establecimiento }}</v-chip>
                                                                    </v-list-item-title>
                                                                    <v-list-item-subtitle class="text--primary">
                                                                        {{ entry.fecha_hora }}
                                                                    </v-list-item-subtitle>
                                                                    <v-list-item-subtitle>
                                                                        
                                                                    </v-list-item-subtitle>
                                                                </v-list-item-content>
                                                            </v-list-item>
                                                        </v-card>
                                                        <v-divider  class="ma-0"></v-divider>
                                                    </template>
                                       
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </v-col> -->

                                <!-- Segundo desplegable -->
                                <!-- <v-col cols="12" sm="4"> 
                                    <v-expansion-panels>
                                        <v-expansion-panel>
                                            <v-expansion-panel-header>
                                                <v-row class="pt-1">
                                                    <v-col cols="12">
                                                        <strong> DIAGNOSTICOS</strong>
                                                    </v-col>
                                                </v-row>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                              
                                                <v-card-text>
                                                    <table  v-for="(entry5, index) in apiAtencionData" :key="entry5.id" class="table table-sm" style="font-size: .78rem">
                                                        <thead>
                                                          
                                                            <tr 
                                                                style="background-color: #f1f1f1">
                                                                <th>CÓDIGO</th>
                                                                <th>NOMBRE</th>
                                                                <th>TIPO DX</th>
                                                               
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="diagnostico in entry5.diagnosticos" :key="diagnostico.id" style="font-size: .83rem">
                                                                <v-chip x-small class="success" oulined>{{diagnostico.ciex_codigo}}</v-chip>
                                                                <td> {{ diagnostico.ciex_nombre }}</td>
                                                                <td> {{ diagnostico.tipo }}</td>
                                                             
                                                               
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </v-card-text>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </v-col> -->

                                <!-- Tercer desplegable -->
                                <!-- <v-col cols="12" sm="4"> 
                                    <v-expansion-panels>
                                        <v-expansion-panel>
                                            <v-expansion-panel-header>
                                                <v-row class="pt-1">
                                                    <v-col cols="12">
                                                        <strong> PROCEDIMIENTOS</strong>
                                                    </v-col>
                                                </v-row>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <table class="table table-sm" style="font-size: .68rem">
                                                    <tbody>
                                                        <tr v-for="(entry, index) in apiAtencionData" :key="entry.id"
                                                            class="custom-list-item">
                                                            <td>
                                                                <div class="d-flex align-center">
                                                                    <v-icon small class="mr-1">mdi-circle</v-icon>
                                                            <td v-for="procedimiento in entry.procedimientos"
                                                                :key="procedimiento.id">
                                                                {{ procedimiento.cpms_nombre }}
                                                            </td>
                                                            </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </v-col> -->
                                 <!-- CUARTO DESPLEGABLE -->
                             <!-- Cuarto desplegable -->
                             <v-col cols="12" >
                                <v-expansion-panels >
                                  <v-expansion-panel  >
                                    <v-expansion-panel-header >
                                      <v-row class="pt-1 " >
                                        <v-col cols="12">
                                          <strong>SOLICITUDES</strong>
                                        </v-col>
                                      </v-row>
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                      <v-card>
                                        <!-- Tabs -->
                                        <v-tabs v-model="tabdos">
                                          <v-tab>LABORATORIO</v-tab>
                                          <v-tab>IMAGENOLOGIA </v-tab>
                                          <v-tab>PROCEDIMIENTO</v-tab>
                                          <v-tab>OTROS</v-tab>
                                        </v-tabs>
                            
                                        <!-- Tabs Content -->
                                        <v-tabs-items v-model="tabdos">
                                          <v-tab-item>
                                            <!-- <v-card-text>
                                           
                                                  <table  v-for="(entry, index) in apiAtencionData" :key="entry.id" class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                      
                                                        <tr 
                                                            style="background-color: #f1f1f1">
                                                            <th>CÓDIGO</th>
                                                            <th>NOMBRE</th>
                                                            <th>TIPO</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="solicitud in entry.solicitudes" :key="solicitud.id" style="font-size: .83rem">
                                                            <td > {{solicitud.cpms_codigo}}</td>
                                                            <td> {{ solicitud.cpms_nombre }}</td>
                                                            <td> {{ solicitud.tipo }}</td>
                                                          
                                                           
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </v-card-text> -->
                                            <v-card-text>
                                                <!-- <template  > -->
                                                  <table  v-for="(entry, index) in apiAtencionData" :key="entry.id"  v-if="entry.solicitudes && entry.solicitudes.length > 0"
                                                    class="table table-sm" 
                                                    style="font-size: .78rem">
                                                    <thead>
                                                      <tr style="background-color: #f1f1f1">
                                                        <th>CÓDIGO</th>
                                                        <th>NOMBRE</th>
                                                        <th>TIPO</th>
                                                      </tr>
                                                    </thead>
                                                    <tbody>
                                                      <tr 
                                                        v-for="solicitud in entry.solicitudes" :key="solicitud.id" 
                                                        style="font-size: .83rem">
                                                        <td>{{ solicitud.cpms_codigo }}</td>
                                                        <td>{{ solicitud.cpms_nombre }}</td>
                                                        <td>{{ solicitud.tipo }}</td>
                                                      </tr>
                                                    </tbody>
                                                  </table>
                                                <!-- </template> -->
                                              </v-card-text>
                                          </v-tab-item>
                                          
                                          <v-tab-item>
                                            <v-card-text>
                                                <table  v-for="(entry1, index) in apiAtencionData" :key="entry1.id"   v-if="entry1.solicitudes && entry1.solicitudes.length > 0"
                                                class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                        <!-- <tr v-for="solicitud in entry1.solicitudes" :key="solicitud.id">
                                                            <td colspan="7" class="text-center"
                                                                style="border: none;">
                                                                <em>{{solicitud.nombre_puntocarga}}</em>
                                                            </td>
                                                        </tr> -->
                                                  
                                                        <tr 
                                                            style="background-color: #f1f1f1">
                                                            <th>CÓDIGO</th>
                                                            <th>NOMBRE</th>
                                                            <th>DX</th>
                                                            <th>CANT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="solicitud in entry1.solicitudes" :key="solicitud.id" style="font-size: .83rem">
                                                            <td > {{solicitud.cpms_codigo}}</td>
                                                            <td> {{ solicitud.nombre_fact }}</td>
                                                            <td> {{ solicitud.ciex_codigo }}</td>
                                                            <td> {{ solicitud.cantidad_solicitada }}</td>
                                                           
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </v-card-text>
                                          </v-tab-item>
                                          <v-tab-item>
                                            <v-card-text>
                                            
                                                  <table  v-for="(entry2, index) in apiAtencionData" :key="entry2.id"  v-if="entry2.procedimientos && entry2.procedimientos.length > 0"
                                                  class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                      
                                                        <tr 
                                                            style="background-color: #f1f1f1">
                                                            <th>Código</th>
                                                            <th>Nombre</th>
                                                            <th>DX</th>
                                                            <th>Resultado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="procedimiento in entry2.procedimientos" :key="procedimiento.id" style="font-size: .83rem">
                                                            <td > {{procedimiento.cpms_codigo}}</td>
                                                            <td> {{ procedimiento.cpms_nombre }}</td>
                                                            <td> {{ procedimiento.ciex_codigo }}</td>
                                                            <td> {{ procedimiento.resultado }}</td>
                                                           
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </v-card-text>
                                          </v-tab-item>
                                          <v-tab-item>
                                            <v-card-text>
                                              
                                            </v-card-text>
                                          </v-tab-item>
                                        </v-tabs-items>
                                      </v-card>
                                    </v-expansion-panel-content>
                                  </v-expansion-panel>
                                </v-expansion-panels>
                              </v-col>

                            <!-- </v-row> -->
                        </v-card-text>
                    </v-tab-item>

                    <!-- Contenido Tab 2: Atención -->
                    <v-tab-item>
                        <v-card-text class="pl-0">
                            <v-timeline align-top dense>
                                <!-- <v-timeline-item v-if="evolucion.RecetasFarm.length > 0" v-for="(evolucion, key) in evoluciones" -->
                                <v-timeline-item v-for="(servicio, index) in apiAtencionData" :key="index"
                                    color="#fcb32c">
                                    <v-expansion-panels>
                                        <v-expansion-panel>
                                            <v-expansion-panel-header>
                                                <v-row class="pt-1">
                                                    <v-col cols="12" sm="3">
                                                        <!-- <strong>{{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}</strong> -->
                                                        <strong> {{ servicio.fecha_hora }}</strong>
                                                        <!-- <strong>Fecha: {{ apiData.fecha_hora }}</strong> -->

                                                    </v-col>
                                                    <v-col cols="12" sm="9">
                                                        {{ servicio.servicios }}
                                                    </v-col>
                                                    <!-- <v-col cols="12" sm="9">
                                                        {{ servicio.nombre_establecimiento }}
                                                    </v-col> -->
                                                    <v-chip small dark color="purple lighten-3">
                                                        {{ servicio.nombre_establecimiento }}
                                                    </v-chip>
                                                </v-row>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <table class="table table-sm" style="font-size: .68rem">

                                                    <!-- <tbody v-for="receta in evolucion.RecetasFarm"> -->
                                                    <tbody>
                                                        <div v-if="servicio.enfermedad">
                                                            <tr>
                                                                <td colspan="7" class="text-center"
                                                                    style="border: none;">
                                                                    <em>ANAMNESIS</em>
                                                                </td>
                                                            </tr>
                                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                                <th>MOTIVO CONSULTA</th>
                                                                <th>RELATO</th>
                                                                <th>TIEMPO ENFERMEDAD</th>
                                                            </tr>
                                                            <tr style="font-size: .83rem">
                                                                <td>{{ servicio.enfermedad.MotivoConsulta }}</td>
                                                                <td>{{ servicio.enfermedad.Relato }}</td>
                                                                <td></td>
                                                            </tr>
                                                        </div>

                                                        <div v-if="servicio.enfermedad">
                                                            <tr>
                                                                <td colspan="7" class="text-center"
                                                                    style="border: none;">
                                                                    <em>ANTECEDENTES</em>
                                                                </td>
                                                            </tr>
                                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                                <th>ALÉRGICOS</th>
                                                                <th>FAMILIARES</th>
                                                                <th>OBSTETRICOS</th>
                                                                <th>OTROS</th>
                                                                <th>PATOLÓGICOS</th>
                                                                <th>QUIRÚRGICOS</th>
                                                            </tr>
                                                            <tr style="font-size: .83rem">
                                                            </tr>
                                                        </div>

                                                        <div v-if="servicio.signos_vitales">

                                                            <tr>
                                                                <td colspan="7" class="text-center"
                                                                    style="border: none;">
                                                                    <em>SIGNOS
                                                                        VITALES</em>
                                                                </td>
                                                            </tr>
                                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                                <th>FC </th>
                                                                <th>FR</th>
                                                                <th>PESO</th>
                                                                <th>PRESIÓN</th>
                                                                <th>PULSO</th>
                                                                <th>SATO2</th>
                                                                <th>TALLA</th>
                                                                <th>TEMP</th>
                                                                <th>PAB</th>
                                                                <th>IMC</th>
                                                            </tr>
                                                            <tr style="font-size: .83rem">
                                                                <td>{{ servicio.signos_vitales.fc }}</td>
                                                                <td>{{ servicio.signos_vitales.fr }}</td>
                                                                <td>{{ servicio.signos_vitales.peso }}</td>
                                                                <td>{{ servicio.signos_vitales.presion }}</td>
                                                                <td>{{ servicio.signos_vitales.pulso }}</td>
                                                                <td>{{ servicio.signos_vitales.sato2 }}</td>
                                                                <td>{{ servicio.signos_vitales.talla }}</td>
                                                                <td>{{ servicio.signos_vitales.temp }}</td>
                                                                <td>{{ servicio.signos_vitales.pab }}</td>
                                                                <td>{{ servicio.signos_vitales.imc }}</td>
                                                            </tr>
                                                        </div>

                                                        <div v-if="servicio.examen_fisico">
                                                            <tr>
                                                                <td colspan="7" class="text-center"
                                                                    style="border: none;">
                                                                    <em>EXAMEN
                                                                        FISICO</em>
                                                                </td>
                                                            </tr>

                                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                                <th>ABDOMEN</th>
                                                                <th>CARDIOVASCULAR</th>
                                                                <th>GENERAL</th>
                                                                <th>GENITOURINARIO</th>
                                                                <th>LOCOMOTOR</th>
                                                                <th>NEUROLÓGICO</th>
                                                                <th>OTROS</th>
                                                                <th>RESPIRATORIO</th>

                                                            </tr>
                                                            <tr style="font-size: .83rem">
                                                                <td></td>
                                                                <td>{{ servicio.examen_fisico.Cardiovascular }}</td>
                                                                <td>{{ servicio.examen_fisico.General }}</td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td></td>
                                                                <td>{{ servicio.examen_fisico.Respiratorio }}</td>
                                                            </tr>
                                                        </div>
                                                        <div>
                                                            <tr>
                                                                <td colspan="7" class="text-center"
                                                                    style="border: none;">
                                                                    <em>APOYO AL DIAGNOSTICO</em>
                                                                </td>
                                                            </tr>
                                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                                <th>DX</th>
                                                                <th>NOMBRE</th>
                                                            </tr>
                                                            <tr v-for="solicitud in servicio.solicitudes"
                                                                :key="solicitud.id" style="font-size: .83rem">
                                                                <td> {{ solicitud.ciex_codigo }}</td>
                                                                <td> {{ solicitud.cpms_nombre }}</td>
                                                            </tr>
                                                        </div>
                                                    </tbody>
                                                </table>
                                            </v-expansion-panel-content>
                                            <v-expansion-panel-content>
                                                <v-expansion-panels multiple>
                                                    <v-expansion-panel>
                                                        <v-expansion-panel-header>
                                                            <strong>PLAN</strong>
                                                        </v-expansion-panel-header>
                                                        <v-expansion-panel-content>
                                                            <table class="table table-sm" style="font-size: .78rem">
                                                                <thead>
                                                                    <tr>
                                                                        <td colspan="7" class="text-center"
                                                                            style="border: none;">
                                                                            <em>PRESCRIPCIÓN</em>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="text-center"
                                                                        style="background-color: #f1f1f1">
                                                                        <th>CÓDIGO</th>
                                                                        <th>INDICACIONES</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="medicamento in servicio.medicamentos"
                                                                        :key="medicamento.id" style="font-size: .83rem">
                                                                        <td class="text-center"> {{
                                                                            medicamento.ciex_codigo }}</td>
                                                                        <td> {{ medicamento.indicaciones }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </v-expansion-panel-content>
                                                    </v-expansion-panel>
                                                </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </v-timeline-item>
                            </v-timeline>
                        </v-card-text>
                    </v-tab-item>

                   
                </v-tabs-items>

            </v-card-text>

            <VisorHistory ref="visorHistory" />

        </v-card>

    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import VisorHistory from './VisorHistory.vue'

export default {
    components: {
        VisorHistory
    },

    data() {
        return {
            icon: 'mdi-eye',
            title: 'VISOR DATOS PACIENTE ',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,
            tabdos: 0,
            tabtres: 0,

            tab: 0, // Inicia en la primera pestaña
            documento_paciente: null,
            documento_medico: null,
            tiempoAtencion: null,
            apiData: null,
            apiAtencionData: null,
            token: '',
            idsolicitud: '',
            dynamicTabContent: "ID: <br>FECHA CREACIÓN: <br>TIEMPO RESTANTE: <br>", // Valor inicial
            controlgenerarAtencion: 0,
            timeoutId: null, // Aquí se define timeoutId en data
            menus: [
                { text: 'Filiacíon',  icon: 'mdi-card-account-details-outline' },
                { text: 'Consulta',  icon: 'mdi-clipboard-text-outline' },
                { text: 'Diagnósticos', icon: 'mdi-loupe' },
                { text: 'Procedimientos',icon: 'mdi-hammer-screwdriver' },
                { text: 'Ordenes/Solicitudes', icon: 'mdi-file-sign' },
                { text: 'Odonto', icon: 'mdi-tooth-outline' },
                { text: 'Egreso',  icon: 'mdi-door-open' },
                // { text: 'Historial', path: 'externa.atencion.historial', icon: 'mdi-history' },
                { text: 'Impresión', icon: 'mdi-printer' },
            ],
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            items: (state) => state.externa.atencion.historial,
        }),
        formattedTabs() {
            return this.tabs.map(tab => {
                if (tab === "ID: FECHA CREACION: TIEMPO RESTANTE:") {
                    return tab.replace(/ /g, '<br>');  // Reemplazar espacios con <br>
                }
                return tab;
            });
        },
    },
    mounted() {
    },
    methods: {
        open(NroDocumentoPaciente, NroDocumentoMedico, tiempoAtencion) {

            console.log(NroDocumentoPaciente, NroDocumentoMedico, tiempoAtencion)
            this.documento_paciente = NroDocumentoPaciente
            this.documento_medico = NroDocumentoMedico
            this.tiempoAtencion = tiempoAtencion
            this.dialog = true
            this.getData()

        },

        close() {
            this.dialog = false

        // Limpiar el temporizador al cerrar el modal
        if (this.timeoutId) {
            clearTimeout(this.timeoutId);
            this.timeoutId = null;
        }
        this.dynamicTabContent="ID: <br>FECHA CREACIÓN: <br>TIEMPO RESTANTE: <br>"   
        },
        async getData() {
            try {
                this.loading = true;
                const response = await axios.post('/externa/datos-api');
                const data = response.data;
                localStorage.setItem('token', data.token);
                this.token = data.token; // Asigna el token a this.token
                await this.generarSolicitud(data.token);

                // Después de obtener la idsolicitud, llamar a generarAtencion
                if (this.idsolicitud) {
                    await this.generarAtencion(data.token);
                }
            } catch (error) {
                // this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
                if (error.response && error.response.status === 401) {
                    this.$toast('error', 'Acceso no autorizado, no se encontraron datos');
                } else {
                    this.$toast('error', 'Ocurrió un error en la solicitud');
                }
            } finally {
                this.loading = false;
            }
        },
        async generarSolicitud(valor) {
            try {
                this.loading = true;
                const response = await axios.post('/externa/datos-solicitud', {
                    token: valor,
                    pac_numero_documento: this.documento_paciente,
                    sol_numero_documento: this.documento_medico.trim(),
                    tiempoAtencion: this.tiempoAtencion,
                });
                const data = response.data;
                this.apiData = data.data;
                console.log('apiData', this.apiData)
                console.log('data', data.data)
                this.idsolicitud = data.data.id
                if (this.apiData) {
                    this.dynamicTabContent = `ID: ${this.apiData.id} <br>FECHA CREACION:  ${this.apiData.created_at} <br>TIEMPO REESTANTE:  ${this.apiData.expires_at}`;
                    // this.timeoutId = setTimeout(() => {
                    //     this.close();
                    // }, 30000);
                    // Calcular el tiempo restante en milisegundos
                    const expiresAt = new Date(this.apiData.expires_at).getTime();
                    const currentTime = new Date().getTime();
                    const timeRemaining = expiresAt - currentTime;

                    // Establecer el temporizador con el tiempo restante
                    if (timeRemaining > 0) {
                        this.timeoutId = setTimeout(() => {
                            this.close();
                            this.$toast('error', 'El tiempo ha expirado y el modal se ha cerrado automáticamente');

                        }, timeRemaining);
                    } else {
                        // Cerrar inmediatamente si el tiempo ya expiró
                        this.close();
                    }
                }
                console.log('response', data); // Muestra el contenido de la respuesta en la consola

            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')

                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        },
        async generarAtencion(token) {
            try {
                this.loading = true;
                const response = await axios.post('/externa/datos-antencion', {
                    token: token,
                    idsolicitud: this.idsolicitud
                });
                const data = response.data;
                this.apiAtencionData = data.data;
                this.controlgenerarAtencion = 1
                console.log('apiData', this.apiData)
                console.log('data', data.data)

            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        },

        printHistoria(IdAtencion) {
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },
    }
}
</script>

<style scoped>
::v-deep .v-tabs-bar {
    border-radius: inherit !important;
    height: 70px !important;
}

.v-tab {
    white-space: pre-line;
    /* Permite el uso de <br> */
    line-height: 1.4;
    /* Ajusta la altura de línea para que el texto sea más espaciado si es necesario */

}

.v-btn:not(.v-btn--round).v-size--default {
    height: 36px;
    min-width: 64px;
    padding: 0 16px;
    left: 350px !important;
}

.no-wrap {
    white-space: nowrap;
    text-align-last: left;
}

</style>