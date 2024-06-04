import { reportOptions } from '@/config/reports';
let reportModulos = reportOptions.map((r) => r.items).flat();
import { groupsLeft } from '@/config/groups';
let subModulos = groupsLeft.map((g) => g.items).flat();
import customs from './customs';
import providers from '@/providers';
let { PERMISSIONS } = providers();
let allGuards = {
    modules: subModulos,
    reports: reportModulos,
    customs: customs
}


export function guardPermissions(to, from, next) {
    // console.log(to.name)
    if (to.name == null || to.name == 'home.logs' || to.name == 'homeNoFound' || to.name == 'noFound' || to.name == 'unauthorized') {
        next();
    } else {
        let guardMod = allGuards.modules.find((m) => to.name.likeCondition(m.to.name));
        let guardRep = allGuards.reports.find((m) => to.name.likeCondition(m.to.name));
        let guardCustom = allGuards.customs.find((m) => to.name.likeCondition(m.to.name));
        let guardType = (guardMod) ? 'CAN' : (guardRep) ? 'REPORT' : (guardCustom) ? guardCustom.guard : 'CAN';
        let guard = guardMod || guardRep || guardCustom;

        // console.log(guard)
        // console.log('permiso', (guard.clave && !PERMISSIONS[guardType](guard.clave, 'C')))

        if (!guard || (guard.clave && !PERMISSIONS[guardType](guard.clave, 'C'))) {
            next({ name: 'unauthorized' });
        }
        next();
    }
}
