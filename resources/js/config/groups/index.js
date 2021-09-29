
import { labGroup } from './groupsLeft/laboratorio';
import { cajaGroup } from './groupsLeft/caja';
import { sisGroup } from './groupsLeft/sis';
import { CQGroup } from './groupsLeft/centroQuirurgico';
import { oxigenoGroup } from './groupsLeft/oxigeno';
import { consultaExternaGroup } from './groupsLeft/consultaExterna';
import { mantenimientoGroup } from './groupsLeft/mantenimiento';
import { configuracionGroup } from './groupsLeft/configuracion';
import {emergenciaGroup} from "./groupsLeft/emergencia";
import { soporteGroup } from "./groupsLeft/soporte";
import { supervisorGroup } from "./groupsLeft/supervisor";
import { inventarioGroup } from "./groupsLeft/inventario";
import { almacenGroup } from "./groupsLeft/almacen";
import { HospitalizacionGroup } from "./groupsLeft/hospitalizacion";

export const groupsLeft = [
    labGroup,
    HospitalizacionGroup,
    cajaGroup,
    sisGroup,
    CQGroup,
    oxigenoGroup,
    consultaExternaGroup,
    emergenciaGroup,
    inventarioGroup,
    almacenGroup,
    mantenimientoGroup,
    configuracionGroup,
    soporteGroup,
    supervisorGroup
];
