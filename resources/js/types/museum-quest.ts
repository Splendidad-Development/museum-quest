export type GameSessionReference = {
    uuid: string;
};

export type Chamber = {
    slug: string;
    position: number;
    patient_name: string;
    condition_label: string;
    condition_title: string;
    symptoms: string[];
    character_image: string;
    skin_detail_image: string | null;
};

export type ChamberStatus = 'not_started' | 'in_progress' | 'completed';

export type ChamberOption = Chamber & {
    status: ChamberStatus;
    /** Null until the chamber's care plan has been chosen. */
    is_correct: boolean | null;
};

export type ChamberProgress = {
    current: number;
    total: number;
};

export type Regimen = {
    id: number;
    slug: string;
    position: number;
    brand_label: string;
    name: string;
    full_name: string;
    product_images: string[];
};

export type ChamberOutcome = {
    is_correct: boolean;
    selected_regimen: Regimen;
    correct_regimen: Regimen;
    explanation: string;
    key_learning: string;
};

export type CompletionResult = {
    chamber: Chamber;
    correct_regimen_name: string;
    is_correct: boolean;
};

export type ArchVariant = 'blue' | 'green' | 'red';
