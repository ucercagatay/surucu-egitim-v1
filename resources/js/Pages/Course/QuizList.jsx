import { Link } from '@inertiajs/react';
import { Trophy, Clock, FileQuestion } from 'lucide-react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function QuizList({ exams = [] }) {
    return (
        <AuthenticatedLayout>
            <div className="mb-6">
                <h1 className="text-2xl font-bold mb-2">Sınavlar</h1>
                <p className="text-muted-foreground">Mevcut sınavlardan birini seçerek başlayabilirsiniz</p>
            </div>

            {exams.length === 0 ? (
                <Card>
                    <CardContent className="py-12 text-center">
                        <Trophy className="w-16 h-16 mx-auto mb-4 text-muted-foreground opacity-50" />
                        <p className="text-muted-foreground">Henüz sınav bulunmuyor</p>
                    </CardContent>
                </Card>
            ) : (
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {exams.map((exam) => (
                        <Link key={exam.id} href={route('quiz.show', exam.id)}>
                            <Card className="cursor-pointer hover:shadow-lg transition-all hover:border-primary h-full">
                                <CardHeader>
                                    <div className="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-3">
                                        <Trophy className="w-6 h-6 text-primary" />
                                    </div>
                                    <CardTitle>{exam.title}</CardTitle>
                                    <CardDescription>{exam.description || 'Sınav açıklaması'}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-3">
                                        <div className="flex items-center gap-2 text-sm">
                                            <Clock className="w-4 h-4 text-muted-foreground" />
                                            <span className="text-muted-foreground">Süre:</span>
                                            <span className="font-medium">{exam.time_limit} dakika</span>
                                        </div>
                                        <div className="flex items-center gap-2 text-sm">
                                            <FileQuestion className="w-4 h-4 text-muted-foreground" />
                                            <span className="text-muted-foreground">Soru:</span>
                                            <span className="font-medium">{exam.questions_count} soru</span>
                                        </div>
                                        <div className="pt-2 border-t">
                                            <div className="flex justify-between items-center">
                                                <span className="text-sm text-muted-foreground">Geçme Notu</span>
                                                <span className="font-semibold text-primary">{exam.passing_score}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        </Link>
                    ))}
                </div>
            )}
        </AuthenticatedLayout>
    );
}
