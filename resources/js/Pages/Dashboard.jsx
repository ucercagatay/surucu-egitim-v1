import { Link } from '@inertiajs/react';
import { BookOpen, PlayCircle, Trophy } from 'lucide-react';
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Progress } from '@/Components/ui/progress';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Dashboard({ categories = [], stats = {}, exams = [] }) {
    const totalVideos = categories.reduce((sum, cat) => sum + cat.totalVideos, 0);
    const completedVideos = categories.reduce((sum, cat) => sum + cat.completedVideos, 0);
    const overallProgress = totalVideos > 0 ? (completedVideos / totalVideos) * 100 : 0;

    return (
        <AuthenticatedLayout>
            {/* Stats Cards */}
            <div className="grid md:grid-cols-3 gap-6 mb-8">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm">Toplam Videolar</CardTitle>
                        <BookOpen className="w-4 h-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl">{totalVideos}</div>
                        <p className="text-xs text-muted-foreground mt-1">
                            {completedVideos} tamamlandı
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm">Genel İlerleme</CardTitle>
                        <PlayCircle className="w-4 h-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl">{Math.round(overallProgress)}%</div>
                        <Progress value={overallProgress} className="mt-2" />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm">Sınavlar</CardTitle>
                        <Trophy className="w-4 h-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl">{exams.length}</div>
                        <p className="text-xs text-muted-foreground mt-1">
                            Mevcut sınav sayısı
                        </p>
                    </CardContent>
                </Card>
            </div>

            {/* Exams */}
            {exams.length > 0 && (
                <div className="mb-8">
                    <div className="flex items-center justify-between mb-6">
                        <h2 className="text-xl font-bold">Sınavlar</h2>
                        <Link href={route('quiz.index')}>
                            <Button variant="outline" size="sm">
                                Tümünü Gör
                            </Button>
                        </Link>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {exams.slice(0, 3).map((exam) => (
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
                                        <div className="space-y-2">
                                            <div className="flex justify-between text-sm">
                                                <span className="text-muted-foreground">Süre</span>
                                                <span>{exam.time_limit} dakika</span>
                                            </div>
                                            <div className="flex justify-between text-sm">
                                                <span className="text-muted-foreground">Soru</span>
                                                <span>{exam.questions_count} soru</span>
                                            </div>
                                            <div className="flex justify-between text-sm">
                                                <span className="text-muted-foreground">Geçme Notu</span>
                                                <span className="font-semibold text-primary">{exam.passing_score}%</span>
                                            </div>
                                        </div>
                                    </CardContent>
                                </Card>
                            </Link>
                        ))}
                    </div>
                </div>
            )}

            {/* Categories */}
            <div>
                <h2 className="mb-6">Eğitim Kategorileri</h2>
                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {categories.map((category) => (
                        <Link key={category.id} href={route('course.show', category.id)}>
                            <Card className="cursor-pointer hover:shadow-lg transition-all hover:border-primary">
                                <CardHeader>
                                    <div className="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-3">
                                        <span className="text-2xl">{category.icon}</span>
                                    </div>
                                    <CardTitle>{category.name}</CardTitle>
                                    <CardDescription>{category.description}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-2">
                                        <div className="flex justify-between text-sm">
                                            <span className="text-muted-foreground">İlerleme</span>
                                            <span>{category.completedVideos}/{category.totalVideos} video</span>
                                        </div>
                                        <Progress 
                                            value={category.totalVideos > 0 ? (category.completedVideos / category.totalVideos) * 100 : 0} 
                                        />
                                    </div>
                                </CardContent>
                            </Card>
                        </Link>
                    ))}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
