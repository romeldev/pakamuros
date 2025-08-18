<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="ANTECEDENTES">
            <v-icon size="26" color="#f0f8ff">mdi-timeline</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" width="1300" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>mdi-timeline</v-icon>
                    ANTECEDENTES
                    <v-btn rounded color="info" class="ml-2 info" x-small @click="openNuevoAntecedente()">
                        <v-icon left>mdi-plus</v-icon>&nbsp;NUEVA
                    </v-btn>
                    <AntecedenteForm ref="AntecedenteForm" @submited="handleAntecedenteForm" />
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <!-- <v-list dense  class="pa-0"> -->
                <v-card-text class="pt-3">
                    <v-row>
                        <!-- Compartimiento 1 que le corresponde a detalle patologico -->
                        <!-- <v-col cols="4">
                            <v-card>
                                <v-card-text>
                                    <v-list dense class="pa-2 overflow-y-auto"
                                        :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '35vh' : '50vh' }">
                                        <v-icon>mdi-account</v-icon>&nbsp;PERSONALES PATOLÓGICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-expansion-panels flat multiple>
                                            <v-expansion-panel v-for="antecedente in antecedentesTipo1"
                                                :key="antecedente.IdPacienteAntecedente">
                                                <v-expansion-panel-header class="py-0 px-0">
                                                    <v-subheader class="pl-0 d-flex align-center">
                                                        <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                        <span>{{ diagnosticosDe(antecedente) }}</span>
                                                    </v-subheader>
                                                </v-expansion-panel-header>

                                                <v-expansion-panel-content class="pt-0">
                                                    <p>
                                                        <strong>Medicación Actual:</strong>
                                                        {{ antecedente.DettalePatologico &&
                                                            antecedente.DettalePatologico.MedicacionActual }}
                                                    </p>
                                                    <p>
                                                        <strong>Fecha Antecedente:</strong>
                                                        {{ antecedente.FechaCreacion | moment('DD/MM/YYYY') }}
                                                    </p>
                                                    <p><strong>Médico:</strong> {{ antecedente.NombreEmpleado }}</p>
                                                    <p><strong>Id Atención:</strong> {{ antecedente.IdAtencion }}</p>
                                                </v-expansion-panel-content>
                                            </v-expansion-panel>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col> -->
                        <v-col cols="4">
                            <v-card height="250px">
                                <v-card-text>
                                    <v-list dense class="pa-2 overflow-y-auto"
                                        :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '20vh' : '20vh' }">
                                        <v-icon>mdi-account</v-icon>&nbsp;PERSONALES PATOLÓGICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-expansion-panels flat multiple>
                                                 <template v-for="antecedente in antecedentesTipo1">
                                                <template
                                                    v-if="antecedente?.DettalePatologico?.DiagnosticosPatologicos?.length">
                                                    <v-expansion-panel
                                                        v-for="(proc, i) in antecedente.DettalePatologico.DiagnosticosPatologicos"
                                                        :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                        <v-expansion-panel-header class="py-0 px-0">
                                                            <v-subheader class="pl-0 d-flex align-center">
                                                                <v-icon color="orange" small
                                                                    class="mr-2">mdi-check-circle</v-icon>
                                                                <span>{{ proc.Descripcion }}</span> 
                                                                 <v-spacer></v-spacer>
                                                                    <strong> {{proc.FechaAntecedente | moment('YYYY') }}</strong>
                                                                
                                                            </v-subheader>
                                                        </v-expansion-panel-header>
                                                        <v-expansion-panel-content class="pt-0">
                                                            <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY') || 'Sin Fecha' }}               
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip></p>
                                                                <p><strong>Medicación Actual:</strong>
                                                                {{ proc.MedicacionActual }}</p>                                                         
                                                        </v-expansion-panel-content>
                                                    </v-expansion-panel>
                                                </template>
                                            </template>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <!-- <v-col cols="4">
                            <v-card>
                                <v-card-text>
                                    <v-list dense class="pa-2 overflow-y-auto"
                                        :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '35vh' : '50vh' }">
                                        <v-icon>mdi-account-group</v-icon>&nbsp;FAMILIARES
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-expansion-panels flat multiple>
                                            <v-expansion-panel v-for="antecedente in antecedentesTipo2"
                                                :key="antecedente.IdPacienteAntecedente">
                                                <v-expansion-panel-header class="py-0 px-0">
                                                    <v-subheader class="pl-0 d-flex align-center">
                                                        <v-icon>mdi-account-circle</v-icon>
                                                        <span>{{ antecedente.DetalleFamiliar.DescripcionFamiliar
                                                        }}</span>
                                                    </v-subheader>
                                                </v-expansion-panel-header>

                                                <v-expansion-panel-content class="pt-0">
                                                    <span>{{ diagnosticosFamiliares(antecedente) }}</span>
                                                    <p>
                                                        <strong>Fecha Antecedente:</strong>
                                                        {{ antecedente.FechaCreacion | moment('DD/MM/YYYY') }}
                                                    </p>
                                                    <p><strong>Médico:</strong> {{ antecedente.NombreEmpleado }}</p>
                                                </v-expansion-panel-content>
                                            </v-expansion-panel>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col> -->
                        <v-col cols="4">
                            <v-card height="250px">
                                <v-card-text>
                                    <v-list dense class="pa-2 overflow-y-auto"
                                       :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '20vh' : '20vh' }">
                                        <v-icon>mdi-account-group</v-icon>&nbsp;FAMILIARES
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                          <v-expansion-panels flat multiple>
                                        <v-expansion-panel >
                                            <!-- HEADER PRINCIPAL GINECOLÓGICO -->
                                            <v-expansion-panel-header class="py-0 px-0">
                                            <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                <span>Padre</span>
                                            </v-subheader>
                                            </v-expansion-panel-header>
                                            <!-- CONTENIDO INTERIOR -->
                                            <v-expansion-panel-content>
                                            <!-- SUBPANELES DE DIAGNÓSTICOS GINECOLÓGICOS -->
                                            <v-expansion-panels flat multiple v-for="antecedente in antecedentesFamiliarPadre" 
                                                            :key="antecedente.IdPacienteAntecedente">
                                                <!-- Si hay diagnósticos -->
                                                <template v-if="antecedente?.DetalleFamiliar?.DiagnosticosFamiliares?.length">
                                                <v-expansion-panel
                                                    v-for="(proc, i) in antecedente.DetalleFamiliar.DiagnosticosFamiliares"
                                                    :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                              <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" small class="mr-2">mdi-check-circle</v-icon>
                                                    <span>
                                                        <!-- {{ proc.Codigo }} class="font-weight-bold ml-2" -->
                                                    <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{ proc.Descripcion }}
                                                            </span>
                                                        </template>
                                                        <span>{{ proc.Codigo }}</span>
                                                        </v-tooltip>
                                                    </span>
                                                </v-subheader>
                                                 </v-expansion-panel-header>
                                                <v-expansion-panel-content class="pt-0">
                                                        <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY') || 'Sin Fecha' }}               
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip></p>
                                                                <p><strong>Medicación Actual:</strong>
                                                                {{ proc.MedicacionActual }}</p> 
                                                </v-expansion-panel-content>
                                                </v-expansion-panel>
                                                </template>                                           
                                            </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                        <v-expansion-panel >
                                            <!-- HEADER PRINCIPAL GINECOLÓGICO -->
                                            <v-expansion-panel-header class="py-0 px-0">
                                            <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                <span>Madre</span>
                                            </v-subheader>
                                            </v-expansion-panel-header>
                                            <!-- CONTENIDO INTERIOR -->
                                            <v-expansion-panel-content>
                                            <!-- SUBPANELES DE DIAGNÓSTICOS GINECOLÓGICOS -->
                                            <v-expansion-panels flat multiple v-for="antecedente in antecedentesFamiliarMadre" 
                                                            :key="antecedente.IdPacienteAntecedente">
                                                <!-- Si hay diagnósticos -->
                                                <template v-if="antecedente?.DetalleFamiliar?.DiagnosticosFamiliares?.length">
                                                <v-expansion-panel
                                                    v-for="(proc, i) in antecedente.DetalleFamiliar.DiagnosticosFamiliares"
                                                    :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                              <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" small class="mr-2">mdi-check-circle</v-icon>
                                                    <span>
                                                        <!-- {{ proc.Codigo }} -->
                                                    <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{ proc.Descripcion }}
                                                            </span>
                                                        </template>
                                                        <span>{{ proc.Codigo }}</span>
                                                        </v-tooltip>
                                                        <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-chip
                                                            class="font-weight-bold"
                                                            label
                                                            outlined
                                                            x-small
                                                            style="margin-left: 20px;"
                                                            v-text="$moment(antecedente.FechaCreacion).format('DD/MM/YYYY')"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            ></v-chip>
                                                        </template>
                                                        <span>Fecha de registro</span>
                                                        </v-tooltip> -->
                                                    <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn
                                                            icon
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            class="ml-2"
                                                            style="padding: 0;"
                                                            >
                                                            <v-avatar size="24">
                                                                <img src="/img/icon/medico.png" alt="Doctor">
                                                            </v-avatar>
                                                            </v-btn>
                                                        </template>
                                                          <span>{{ antecedente.NombreEmpleado}}</span>
                                                        </v-tooltip> -->
                                                    </span>
                                                </v-subheader>
                                                </v-expansion-panel-header>
                                                  <v-expansion-panel-content class="pt-0">
                                                        <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY') || 'Sin Fecha' }}               
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip></p>
                                                                <p><strong>Medicación Actual:</strong>
                                                                {{ proc.MedicacionActual }}</p> 
                                                </v-expansion-panel-content>
                                                </v-expansion-panel>
                                                </template>                                           
                                            </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                              <v-expansion-panel >
                                            <!-- HEADER PRINCIPAL GINECOLÓGICO -->
                                            <v-expansion-panel-header class="py-0 px-0">
                                            <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                <span>Hermano</span>
                                            </v-subheader>
                                            </v-expansion-panel-header>
                                            <!-- CONTENIDO INTERIOR -->
                                            <v-expansion-panel-content>
                                            <!-- SUBPANELES DE DIAGNÓSTICOS GINECOLÓGICOS -->
                                            <v-expansion-panels flat multiple v-for="antecedente in antecedentesFamiliarHermano" 
                                                            :key="antecedente.IdPacienteAntecedente">
                                                <!-- Si hay diagnósticos -->
                                                <template v-if="antecedente?.DetalleFamiliar?.DiagnosticosFamiliares?.length">
                                                <v-expansion-panel
                                                    v-for="(proc, i) in antecedente.DetalleFamiliar.DiagnosticosFamiliares"
                                                    :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                              <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" small class="mr-2">mdi-check-circle</v-icon>
                                                    <span>
                                                        <!-- {{ proc.Codigo }} -->
                                                    <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{ proc.Descripcion }}
                                                            </span>
                                                        </template>
                                                        <span>{{ proc.Codigo }}</span>
                                                        </v-tooltip>
                                                        <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-chip
                                                            class="font-weight-bold"
                                                            label
                                                            outlined
                                                            x-small
                                                            style="margin-left: 20px;"
                                                            v-text="$moment(antecedente.FechaCreacion).format('DD/MM/YYYY')"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            ></v-chip>
                                                        </template>
                                                        <span>Fecha de registro</span>
                                                        </v-tooltip> -->
                                                    <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn
                                                            icon
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            class="ml-2"
                                                            style="padding: 0;"
                                                            >
                                                            <v-avatar size="24">
                                                                <img src="/img/icon/medico.png" alt="Doctor">
                                                            </v-avatar>
                                                            </v-btn>
                                                        </template>
                                                          <span>{{ antecedente.NombreEmpleado}}</span>
                                                        </v-tooltip> -->
                                                    </span>
                                                </v-subheader>
                                                  </v-expansion-panel-header>
                                                          <v-expansion-panel-content class="pt-0">
                                                        <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY') || 'Sin Fecha' }}               
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip></p>
                                                                <p><strong>Medicación Actual:</strong>
                                                                {{ proc.MedicacionActual }}</p> 
                                                </v-expansion-panel-content>
                                                </v-expansion-panel>
                                                </template>                                           
                                            </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <!-- Compartimiento 3 que le corresponde a detalle quirurgicos -->
                        <v-col cols="4">
                            <v-card height="250px">
                                <v-card-text>
                                    <v-list dense class="pa-2 overflow-y-auto"
                                          :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '20vh' : '20vh' }">
                                        <v-icon>mdi-knife</v-icon>&nbsp;QUIRÚRGICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                        <v-expansion-panels flat multiple>
                                            <template v-for="antecedente in antecedentesTipo3">
                                                <template
                                                    v-if="antecedente?.DetalleQuirurgico?.ProcedimientosQuirurgicos?.length">
                                                    <v-expansion-panel
                                                    
                                                        v-for="(proc, i) in antecedente.DetalleQuirurgico.ProcedimientosQuirurgicos"
                                                        :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                        <v-expansion-panel-header class="py-0 px-0">
                                                            <v-subheader class="pl-0 d-flex align-center">
                                                                <v-icon color="orange" small
                                                                    class="mr-2">mdi-check-circle</v-icon>
                                                                <span>{{ proc.Nombre }}</span>
                                                              <v-spacer></v-spacer>
                                                                
                                                                <strong>{{
                                                                    proc.FechaAntecedente
                                                                    | moment('YYYY') }}
                                                              </strong>
                                                            </v-subheader>
                                                        </v-expansion-panel-header>
                                                     <v-tooltip bottom v-for="(proce, i) in antecedente.DetalleQuirurgico.DiagnosticosQuirurgicos"
                                                                :key="`proce-${i}-${antecedente.IdPacienteAntecedente}`">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-chip
                                                            class="font-weight-bold"
                                                            label
                                                            outlined
                                                            x-small
                                                            v-text="proce.Codigo"
                                                            style="margin-left: 20px;"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            ></v-chip>
                                                        </template>
                                                        <span>{{ proce.Descripcion }}</span>
                                                        </v-tooltip>
                                                        <v-expansion-panel-content class="pt-0">
                                                         <p></p>
                                                            <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY')  }}
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip>
                                                                </p>
                                                                <p><strong>Establecimiento:</strong>
                                                                <!-- {{ proc.MedicacionActual }}    -->
                                                                {{ proc.EstablecimientoProcedimiento }}</p>                                                         
                                                        </v-expansion-panel-content>
                                                    </v-expansion-panel>
                                                </template>
                                                <!-- <v-expansion-panel v-else
                                                    :key="`sin-proc-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                                        <v-subheader class="pl-0 d-flex align-center">
                                                            <v-icon color="grey" small
                                                                class="mr-2">mdi-information</v-icon>
                                                            <span>{{ antecedente.Descripcion || 'Sin descripción'
                                                            }}</span>
                                                        </v-subheader>
                                                    </v-expansion-panel-header>
                                                    <v-expansion-panel-content class="pt-0">
                                                        <p><strong>Médico:</strong> {{ antecedente.NombreEmpleado }}</p>
                                                        <p><strong>Atención ID:</strong> {{ antecedente.IdAtencion }}
                                                        </p>
                                                    </v-expansion-panel-content>
                                                </v-expansion-panel> -->
                                            </template>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <v-col cols="4">
                            <!-- Compartimiento 4 que le corresponde a detalle alergias -->
                            <v-card height="250px">
                                <v-card-text class="pa-0">
                                    <v-list dense class="pa-2 overflow-y-auto" 
                                    :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '20vh' : '20vh' }">
                                        <!-- Item 1 -->
                                        <v-list dense class="pa-2 overflow-y-auto"
                                           >
                                            <v-icon>mdi-alert</v-icon>&nbsp;ALERGIAS
                                            <v-divider class="ma-0 mb-2"></v-divider>
                                            <v-expansion-panels flat multiple>
                                                <template v-for="antecedente in antecedentesTipo6">
                                                    <template v-if="antecedente?.DetalleAlergia">
                                                        <v-expansion-panel
                                                            :key="`proc-${antecedente.IdPacienteAntecedente}`">
                                                            <v-expansion-panel-header class="py-0 px-0">
                                                                <v-subheader class="pl-0 d-flex align-center">
                                                                    <v-icon color="orange" small
                                                                        class="mr-2">mdi-check-circle</v-icon>
                                                                    <span>{{ antecedente.DetalleAlergia.Descripcion ||
                                                                        'Sin descripción' }}</span>
                                                                </v-subheader>
                                                            </v-expansion-panel-header>
                                                            <v-expansion-panel-content class="pt-0">
                                                                    <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip>
                                                            </v-expansion-panel-content>
                                                        </v-expansion-panel>
                                                    </template>
                                                </template>
                                            </v-expansion-panels>
                                        </v-list>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <v-col cols="4">
                            <!-- Compartimiento 5 que le corresponde a detalle ginecologico -->
                            <v-card height="250px">
                                <v-card-text >
                                    <v-list dense class="pa-2 overflow-y-auto"
                                        :style="{ 'max-height': $vuetify.breakpoint.smAndDown ? '20vh' : '20vh' }">
                                        <v-icon>mdi-human-pregnant</v-icon>&nbsp;GINECO-OBSTÉTRICOS
                                        <v-divider class="ma-0 mb-2"></v-divider>
                                    <v-expansion-panels flat multiple>
                                        <v-expansion-panel >
                                            <!-- HEADER PRINCIPAL GINECOLÓGICO -->
                                            <v-expansion-panel-header class="py-0 px-0">
                                            <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                <span>Ginecológicos</span>
                                            </v-subheader>
                                            </v-expansion-panel-header>
                                            <!-- CONTENIDO INTERIOR -->
                                            <v-expansion-panel-content>
                                            <!-- SUBPANELES DE DIAGNÓSTICOS GINECOLÓGICOS -->
                                            <v-expansion-panels flat multiple v-for="antecedente in antecedentesTipo4"
                                                            :key="antecedente.IdPacienteAntecedente">
                                                <!-- Si hay diagnósticos -->
                                                <template v-if="antecedente?.DetalleGinecologico?.DiagnosticosGinecologicos?.length">
                                                <v-expansion-panel
                                                    v-for="(proc, i) in antecedente.DetalleGinecologico.DiagnosticosGinecologicos"
                                                    :key="`proc-${i}-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                                    <v-subheader class="pl-0 d-flex align-center">
                                                        <v-icon color="orange" small class="mr-2">mdi-check-circle</v-icon>
                                                        <span>  <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            class="font-weight-bold ml-2"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{ proc.Descripcion }}
                                                            </span>
                                                        </template>
                                                        <span>{{ proc.Codigo }}</span>
                                                        </v-tooltip>
                                                        <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            class="font-weight-bold ml-2"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{
                                                                    antecedente.DetalleGinecologico.FechaCreacion
                                                                    | moment('YYYY/MM')  }}
                                                            </span>
                                                        </template>
                                                        <span>Fecha de antecedente</span>
                                                        </v-tooltip> -->
                                                              <!-- <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn
                                                            icon
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            class="ml-2"
                                                            style="padding: 0;"
                                                            >
                                                            <v-avatar size="24">
                                                                <img src="/img/icon/medico.png" alt="Doctor">
                                                            </v-avatar>
                                                            </v-btn>
                                                        </template>
                                                          <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                        </v-tooltip> -->
                                                          
                                                    </span>
                                                         <v-spacer></v-spacer>
                                                                
                                                                <strong>{{
                                                                    proc.FechaAntecedente
                                                                    | moment('YYYY') }}
                                                              </strong>
                                                    </v-subheader>
                                                    </v-expansion-panel-header>

                                                    <v-expansion-panel-content class="pt-0">
                                                                  <p></p>
                                                            <p><strong>Fecha Antecedente:</strong> {{
                                                                proc.FechaAntecedente |
                                                                moment('DD/MM/YYYY')  }}
                                                                <v-tooltip bottom>
                                                                    <template v-slot:activator="{ on, attrs }">
                                                                        <v-btn
                                                                        icon
                                                                        v-bind="attrs"
                                                                        v-on="on"
                                                                        class="ml-2"
                                                                        style="padding: 0;"
                                                                        >
                                                                        <v-avatar size="24">
                                                                            <img src="/img/icon/medico.png" alt="Doctor">
                                                                        </v-avatar>
                                                                        </v-btn>
                                                                    </template>
                                                                 <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                               </v-tooltip>
                                                                </p>
                                                                <p><strong>Establecimiento:</strong>
                                                                {{ proc.MedicacionActual }}   
                                                              </p> 
                                                    
                                                    </v-expansion-panel-content>
                                                </v-expansion-panel>
                                                </template>                                       
                                            </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                        </v-expansion-panels>
                                    <v-expansion-panels flat multiple>
                                        <v-expansion-panel >
                                            <!-- HEADER PRINCIPAL GINECOLÓGICO -->
                                            <v-expansion-panel-header class="py-0 px-0">
                                            <v-subheader class="pl-0 d-flex align-center">
                                                <v-icon color="orange" class="mr-2">mdi-check-circle</v-icon>
                                                <span>Obstétricos</span>
                                            </v-subheader>
                                            </v-expansion-panel-header>
                                            <!-- CONTENIDO INTERIOR -->
                                            <v-expansion-panel-content>
                                            <!-- SUBPANELES DE DIAGNÓSTICOS GINECOLÓGICOS -->
                                            <v-expansion-panels flat multiple v-for="antecedente in antecedentesTipo5" :key="antecedente.IdPacienteAntecedente">
                                                <!-- Si hay diagnósticos -->
                                                <template  v-if="antecedente?.DetalleObstetrico">
                                                <v-expansion-panel
                                                    :key="`proc-${antecedente.IdPacienteAntecedente}`">
                                                    <v-expansion-panel-header class="py-0 px-0">
                                                    <v-subheader class="pl-0 d-flex align-center">
                                                        <v-icon color="orange" small class="mr-2">mdi-check-circle</v-icon>
                                                        <span>
                                                       <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <span
                                                            class="font-weight-bold ml-2"
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            style="cursor: pointer;"
                                                            >
                                                            {{ antecedente.FechaCreacion | moment('DD/MM/YYYY') }}
                                                            </span>
                                                        </template>
                                                        <span>Fecha de registro</span>
                                                        </v-tooltip>
                                                        <v-tooltip bottom>
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn
                                                            icon
                                                            v-bind="attrs"
                                                            v-on="on"
                                                            class="ml-2"
                                                            style="padding: 0;"
                                                            >
                                                            <v-avatar size="24">
                                                                <img src="/img/icon/medico.png" alt="Doctor">
                                                            </v-avatar>
                                                            </v-btn>
                                                        </template>
                                                          <span>Médico que registró: {{ antecedente.NombreEmpleado}}</span>
                                                        </v-tooltip></span>
                                                    </v-subheader>
                                                    </v-expansion-panel-header>
                                                 <v-tooltip bottom>
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-chip
                                                        class="font-weight-bold"
                                                        label
                                                        outlined
                                                        x-small
                                                        style="margin-left: 20px;"
                                                        v-bind="attrs"
                                                        v-on="on"
                                                        >
                                                        G{{ antecedente.DetalleObstetrico.Gestaciones }}
                                                        P{{ antecedente.DetalleObstetrico.Parto }}-
                                                        {{ antecedente.DetalleObstetrico.Preterminos }}-
                                                        {{ antecedente.DetalleObstetrico.Abortos }}-
                                                        {{ antecedente.DetalleObstetrico.HijosVivos }}
                                                        </v-chip>
                                                    </template>
                                                    <span>Resumen obstétrico</span>
                                                    </v-tooltip>
                                                                <v-tooltip bottom>
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-chip
                                                        class="font-weight-bold"
                                                        label
                                                        outlined
                                                        x-small
                                                        style="margin-left: 20px;"
                                                        v-bind="attrs"
                                                        v-on="on"
                                                        >
                                                         F.U.R. {{ antecedente.DetalleObstetrico.FUR | moment('DD/MM/YYYY')  }} 
                                                  
                                                        </v-chip>
                                                    </template>
                                                    <span>F.U.R.</span>
                                                    </v-tooltip>
                                                    <v-expansion-panel-content class="pt-0">
                                                    <!-- <p>G{{ antecedente.DetalleObstetrico.Gestaciones }} P{{ antecedente.DetalleObstetrico.Parto }}-{{ antecedente.DetalleObstetrico.Preterminos }}-{{ antecedente.DetalleObstetrico.Abortos }}-{{ antecedente.DetalleObstetrico.HijosVivos }}</p> -->
                                                     <p></p>
                                                    <p>{{ antecedente.DetalleObstetrico.Parto }} partos a término</p> 
                                                    <p>{{ antecedente.DetalleObstetrico.Preterminos}} pretérmino</p>
                                                    <p>{{ antecedente.DetalleObstetrico.Abortos}} aborto</p>
                                                    <p>{{ antecedente.DetalleObstetrico.HijosVivos}} hijos vivos</p>
                                                    </v-expansion-panel-content>
                                                </v-expansion-panel>
                                                </template>
                                                <!-- Si NO hay diagnósticos -->
                                            </v-expansion-panels>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                        </v-expansion-panels>
                                    </v-list>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import AntecedenteForm from './AntecedenteForm.vue'
import { mapState } from 'vuex'


export default {
    props: {
        IdAtencion: { type: Number },
    },
    components: {
        AntecedenteForm,
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'ANTECEDENTES',
            // apiResource: '/lab/orden',
            apiResource: '/externa/atencioness',
            loading: false,
            dialog: false,
            openPanels: [], // Inicialmente ningún panel expandido
            key: null, // Declarar "key" como reactiva

            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'FechaCreacion', value: 'FechaCreacion' },
                { text: 'DescripcionMedicoTratante', value: 'DescripcionMedicoTratante' },
                { text: 'NombreAreas', value: 'NombreAreas' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Resultado', value: 'Resultado' },
                { text: 'DescripcionExamenes', value: 'DescripcionExamenes' },

            ],
            emerHospi: [2, 3],
            ce: 1,
            items: [],
            loadedData: false,
        }
    },
    mounted() {
        console.log('atencion', this.atencion);
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
        }),
        isScreenWide() {
            return this.$vuetify.breakpoint.width >= 700;
        },
        antecedentesTipo1() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 1);
        },
        antecedentesTipo2() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 2);
        },
       antecedentesFamiliarPadre() {
            return this.atencion?.Antecedentes?.filter(
            a => a.IdTipoAntecedente === 2 && a.DetalleFamiliar?.IdTipoFamiliar === 1
            ) || [];
        },
        antecedentesFamiliarMadre() {
            return this.atencion?.Antecedentes?.filter(
            a => a.IdTipoAntecedente === 2 && a.DetalleFamiliar?.IdTipoFamiliar === 2
            ) || [];
        },
        antecedentesFamiliarHermano() {
            return this.atencion?.Antecedentes?.filter(
            a => a.IdTipoAntecedente === 2 && a.DetalleFamiliar?.IdTipoFamiliar === 3
            ) || [];
        },
        antecedentesTipo3() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 3);
        },
        antecedentesTipo6() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 6);
        },
        antecedentesTipo4() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 4);
        },
        antecedentesTipo5() {
            return this.atencion.Antecedentes.filter(a => a.IdTipoAntecedente === 5);
        }




    },

    methods: {
        diagnosticosDe(antecedente) {
            const lista = antecedente.DettalePatologico &&
                antecedente.DettalePatologico.DiagnosticosPatologicos;

            if (lista && lista.length > 0) {
                return lista.map(function (d) {
                    return d.Descripcion;
                }).join(', ');
            }

            return antecedente.Descripcion || 'Sin descripción';
        },
        diagnosticosFamiliares(antecedente) {
            const lista = antecedente.DetalleFamiliar &&
                antecedente.DetalleFamiliar.DiagnosticosFamiliares;

            if (lista && lista.length > 0) {
                return lista.map(function (d) {
                    return d.Descripcion;
                }).join(', ');
            }

            return antecedente.Descripcion || 'Sin descripción';
        },
        diagnosticosQuirurgicos(antecedente) {
            const lista = antecedente.DetalleQuirurgico &&
                antecedente.DetalleQuirurgico.ProcedimientosQuirurgicos;

            if (lista && lista.length > 0) {
                return lista.map(function (d) {
                    return d.Nombre;
                }).join(', ');
            }

            return antecedente.Descripcion || 'Sin descripción';
        },

        medicacionDe(antecedente) {
            return antecedente.DettalePatologico && antecedente.DettalePatologico.MedicacionActual
                ? antecedente.DettalePatologico.MedicacionActual
                : 'No especificada';
        },

        openNuevoAntecedente() {
            const antecedente = {
                IdAtencion: this.atencion.IdAtencion,

            }

            this.$refs.AntecedenteForm.open(antecedente)
        },

        handleAntecedenteForm(data) {

            // Agregar evolucion al store de la atencion
            this.$store.commit('externa/atencion/ADD_ANTECEDENTE', data)

            // this.btnNav = 0

            // const config = {
            //     name: 'emer.atencion.evolucion.consulta',
            //     params: {
            //         id: data.IdAtencion,
            //         IdEvolucion: data.IdEvolucion,
            //     }
            // }
            // this.$router.replace(config)
        },


        open() {
            this.dialog = true
            if (!this.loadedData) this.getData()
        },
        togglePanel(index) {
            if (this.openPanels.includes(index)) {
                this.openPanels = this.openPanels.filter(i => i !== index);  // Cierra
            } else {
                this.openPanels = [...this.openPanels, index];  // Abre
            }
        },
        close() {
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                const { data } = await axios.get(`${this, this.apiResource}/${this.IdAtencion}/historiall`)
                this.items = data.data
                this.loadedData = true

                //await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style scoped>
.data-table>>>thead th {
    background: #124A71 !important;
}

.red--text {
    color: red !important;
}

.indigo--text {
    color: blue !important;
}

.black--text {
    color: black !important;
}

.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 4px;
}

/* Contenedor con altura fija y scroll */
.v-expansion-panel-content {
    max-height: 500px;
    overflow-y: auto;
}

/* Encabezado fijo */
.v-expansion-panel-header {
    position: sticky;
    top: 0;
    background: white;
    z-index: 2;
}
</style>
