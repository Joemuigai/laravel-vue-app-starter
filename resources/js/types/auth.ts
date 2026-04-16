export type User = {
    id: string;
    name: string;
    email: string;
    phone_number: string | null;
    gender: string | null;
    date_of_birth: string | null;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
};

export type Auth = {
    user: User;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
