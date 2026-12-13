import type { ArchVariant } from '@/types';

const assetBase = '/images/museum-quest';

export const questAssets = {
    museumHall: `${assetBase}/museum-hall-wide.webp`,
    goldCta: `${assetBase}/gold-cta.webp`,
    progressHud: `${assetBase}/chamber-progress-hud.webp`,
    clinicalPanel: `${assetBase}/clinical-panel.webp`,
    namePlaque: `${assetBase}/name-plaque.webp`,
    arches: {
        blue: `${assetBase}/chamber-arch-blue.webp`,
        green: `${assetBase}/chamber-arch-green.webp`,
        red: `${assetBase}/chamber-arch-red.webp`,
    } satisfies Record<ArchVariant, string>,
    stations: {
        ceramides: {
            station: `${assetBase}/station-ceramides.webp`,
            orb: `${assetBase}/orb-ceramides.webp`,
        },
        cholesterol: {
            station: `${assetBase}/station-cholesterol.webp`,
            orb: `${assetBase}/orb-cholesterol.webp`,
        },
        freeFattyAcid: {
            station: `${assetBase}/station-free-fatty-acid.webp`,
            orb: `${assetBase}/orb-free-fatty-acid.webp`,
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

let hasPreloadedQuestAssets = false;

/**
 * Warm the browser cache with every shared game image once the first screen
 * has rendered, so later screens appear without waiting on downloads.
 */
export function preloadQuestAssets(): void {
    if (hasPreloadedQuestAssets) {
        return;
    }

    hasPreloadedQuestAssets = true;

    const urls = [
        questAssets.goldCta,
        questAssets.progressHud,
        questAssets.clinicalPanel,
        questAssets.namePlaque,
        ...Object.values(questAssets.arches),
        ...Object.values(questAssets.stations).flatMap((station) => [
            station.station,
            station.orb,
        ]),
    ];

    const startPreloading = (): void => {
        for (const url of urls) {
            const image = new Image();
            image.decoding = 'async';
            image.src = url;
        }
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(startPreloading, { timeout: 2000 });
    } else {
        setTimeout(startPreloading, 500);
    }
}
