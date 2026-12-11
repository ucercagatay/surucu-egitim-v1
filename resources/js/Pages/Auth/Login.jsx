import { useForm, usePage } from '@inertiajs/react';
import { Input } from '@/Components/ui/input';
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { GraduationCap, Lock, User } from 'lucide-react';

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
    });

    // Errors from a redirect (e.g. expired membership, suspended school) arrive as page props,
    // not through useForm, which only holds errors from this form's own submissions.
    const pageErrors = usePage().props.errors ?? {};
    const emailError = errors.email ?? pageErrors.email;

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('login'));
    };

    return (
        <div className="min-h-screen bg-gradient-to-br from-[#3A4D61] to-[#4a5d71] flex items-center justify-center p-4">
            <Card className="w-full max-w-md shadow-2xl">
                <CardHeader className="space-y-1 flex flex-col items-center pb-8 pt-8">
                    <div className="w-16 h-16 bg-primary rounded-full flex items-center justify-center mb-4">
                        <GraduationCap className="w-8 h-8 text-white" />
                    </div>
                    <CardTitle className="text-2xl text-center">Sürücü Kursu Eğitim Platformu</CardTitle>
                    <CardDescription className="text-center">
                        Hesabınıza giriş yapın
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div className="space-y-2">
                            <label htmlFor="email" className="flex items-center gap-2">
                                <User className="w-4 h-4" />
                                E-posta
                            </label>
                            <Input
                                id="email"
                                type="email"
                                placeholder="E-posta adresinizi giriniz"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                                className="bg-input-background border-border"
                            />
                            {emailError && (
                                <p className="text-destructive text-sm">{emailError}</p>
                            )}
                        </div>
                        <div className="space-y-2">
                            <label htmlFor="password" className="flex items-center gap-2">
                                <Lock className="w-4 h-4" />
                                Şifre
                            </label>
                            <Input
                                id="password"
                                type="password"
                                placeholder="Şifrenizi giriniz"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                                className="bg-input-background border-border"
                            />
                            {errors.password && (
                                <p className="text-destructive text-sm">{errors.password}</p>
                            )}
                        </div>
                        {errors.message && (
                            <p className="text-destructive text-sm">{errors.message}</p>
                        )}
                        <Button type="submit" disabled={processing} className="w-full bg-primary hover:bg-primary/90">
                            {processing ? 'Giriş yapılıyor...' : 'Giriş Yap'}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    );
}
