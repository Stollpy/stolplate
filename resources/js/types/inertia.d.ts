import { PageProps as InertiaPageProps } from '@inertiajs/core';

export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
    current_team_id: number | null;
    profile_photo_path: string | null;
    profile_photo_url: string;
    two_factor_enabled: boolean;
    created_at: string;
    updated_at: string;
}

export interface Team {
    id: number;
    name: string;
    personal_team: boolean;
    created_at: string;
    updated_at: string;
}

export interface PageProps extends InertiaPageProps {
    auth: {
        user: User | null;
    };
    jetstream: {
        canCreateTeams: boolean;
        canManageTwoFactorAuthentication: boolean;
        canUpdatePassword: boolean;
        canUpdateProfileInformation: boolean;
        hasEmailVerification: boolean;
        flash: {
            bannerStyle?: string;
            banner?: string;
            token?: string;
        };
        hasAccountDeletionFeatures: boolean;
        hasApiFeatures: boolean;
        hasTeamFeatures: boolean;
        hasTermsAndPrivacyPolicyFeature: boolean;
        managesProfilePhotos: boolean;
    };
    errorBags: Record<string, Record<string, string[]>>;
    errors: Record<string, string>;
}

declare module '@inertiajs/vue3' {
    export function usePage<T extends PageProps>(): { props: T };
}
