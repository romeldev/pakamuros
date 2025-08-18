import Vue from "vue";
import Vuex from "vuex";
import createPersistedState from "vuex-persistedstate";
import SecureLS from "secure-ls";
var ls = new SecureLS({ isCompression: false });

Vue.use(Vuex);

import { auth } from './auth';
import { config } from './config';
import { lab } from './lab';
import { notification } from './notification';
import { log } from './log';
//import { odontoMod } from '@moduleCE/plugins/store';
import { caja } from "@moduleCaja/store";
import { emergencia } from '@moduleEmer/store/index';
import anatopatologia from '@moduleAnatoPato/store/index';
import topico from '@moduleTopico/store/index';
import rehabilitacion from '@moduleReh/store/index';
import enfermeria from '@moduleEnfermeria/store/index';
import obstetricia from '@moduleObstetricia/store/index';
import externa from '@moduleCE/store/index';
import ceStore from "@moduleCE/store";
import { repo } from '@moduleRepo/store/index';
import { printserver } from './printserver';
import hosp from '@moduleHosp/store';
import cqx from '@moduleCQX/store';
import soporte from '@moduleSoporte/store';
import bs from '@moduleBS/store';
import archivo from '@moduleArchivo/store';
import farmacia from '@moduleFarm/store';
import labv1 from '@moduleLab/store';

import printer from './printer';
import system from './system';
import epidemio from '@moduleEpi/store';
import hl7 from '@moduleHL7/store';
import procedimiento from '@moduleProcedimiento/store/index';

const dataState = new createPersistedState({
    paths: [
        'auth.user',
        'auth.cargos',
        'auth.items',
        'auth.groups',
        'auth.reportPermissions',
        'lab.paciente',
        'lab.pruebaOrden',
        'config.env',
        'log.logs',
        'caja.config.defaultPrinter',
        'farmacia.maestras.IdFarmVenta',
        'farmacia.maestras.IdFarmNIF',
        'farmacia.maestras.IdFarmNSF',
        'farmacia.maestras.IdFarmNI',
        'farmacia.maestras.IdFarmNS',
        'farmacia.maestras.IdFarmIntervSan',
        'farmacia.maestras.IdFarmDonacion',
        'farmacia.maestras.ShowProductoVencido',
        'labv1.orden'
    ],
    storage: {
        getItem: (key) => ls.get(key),
        setItem: (key, value) => ls.set(key, value),
        removeItem: (key) => ls.remove(key),
    },
})

export default new Vuex.Store({
    modules: {
        auth,
        config,
        lab,
        notification,
        log,
        ceStore,
        externa,
        emergencia,
        anatopatologia,
        topico,
        rehabilitacion,
        enfermeria,
        obstetricia,
        repo,
        printserver,
        caja,
        hosp,
        cqx,
        soporte,
        bs,
        archivo,
        printer,
        farmacia,
        system,
        labv1,
        epidemio,
        hl7,
        procedimiento
    },
    plugins: [dataState],
});
