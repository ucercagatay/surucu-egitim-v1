import { Link } from '@inertiajs/react';
import { LogOut, User } from 'lucide-react';
import { Button } from '@/Components/ui/button';
import { usePage } from '@inertiajs/react';

export default function AuthenticatedLayout({ children }) {
    const { auth } = usePage().props;
    const username = auth?.user?.name || 'Kullanıcı';

    return (
        <div className="min-h-screen bg-secondary">
            {/* Header */}
            <header className="bg-primary text-white shadow-lg">
                <div className="container mx-auto px-4 py-6">
                    <div className="flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                                <User className="w-6 h-6 text-primary" />
                            </div>
                            <div>
                                <h1 className="text-xl text-white">Hoş Geldiniz, {username}</h1>
                                <p className="text-sm text-white/80">Sürücü Kursu Eğitim Platformu</p>
                            </div>
                        </div>
                        <Link href={route('logout')} method="post" as="button">
                            <Button 
                                variant="outline" 
                                className="bg-white/10 border-white/20 text-white hover:bg-white/20"
                            >
                                <LogOut className="w-4 h-4 mr-2" />
                                Çıkış Yap
                            </Button>
                        </Link>
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <main className="container mx-auto px-4 py-8">
                {children}
            </main>
        </div>
    );
}
