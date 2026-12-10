import type { ArchVariant } from '@/types';

const assetBase = '/images/museum-quest';

export const questAssets = {
    museumHall: `${assetBase}/museum-hall.png`,
    goldCta: `${assetBase}/gold-cta.png`,
    progressHud: `${assetBase}/chamber-progress-hud.png`,
    clinicalPanel: `${assetBase}/clinical-panel.png`,
    namePlaque: `${assetBase}/name-plaque.png`,
    arches: {
        blue: `${assetBase}/chamber-arch-blue.png`,
        green: `${assetBase}/chamber-arch-green.png`,
        red: `${assetBase}/chamber-arch-red.png`,
    } satisfies Record<ArchVariant, string>,
    stations: {
        ceramides: {
            station: `${assetBase}/station-ceramides.png`,
            orb: `${assetBase}/orb-ceramides.png`,
        },
        cholesterol: {
            station: `${assetBase}/station-cholesterol.png`,
            orb: `${assetBase}/orb-cholesterol.png`,
        },
        freeFattyAcid: {
            station: `${assetBase}/station-free-fatty-acid.png`,
            orb: `${assetBase}/orb-free-fatty-acid.png`,
        },
    },
} as const;

/** "CHAMBER 1  ·  SARAH" style eyebrow used across the chamber screens. */
export function chamberEyebrow(position: number, patientName: string): string {
    return `CHAMBER ${position}  ·  ${patientName.toUpperCase()}`;
}

export function padPosition(position: number): string {
    return String(position).padStart(2, '0');
}
