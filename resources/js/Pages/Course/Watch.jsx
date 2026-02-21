import { Link, router } from '@inertiajs/react';
import { ArrowLeft, CheckCircle2, PlayCircle } from 'lucide-react';
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Progress } from '@/Components/ui/progress';
import { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Watch({ category, videos = [], completedVideos = 0 }) {
    const [selectedVideo, setSelectedVideo] = useState(videos[0] || null);
    const [processing, setProcessing] = useState(false);
    const progressPercentage = videos.length > 0 ? (completedVideos / videos.length) * 100 : 0;

    const handleMarkComplete = () => {
        if (selectedVideo && !selectedVideo.completed && !processing) {
            setProcessing(true);
            
            // Inertia ile POST isteği gönder, backend redirect döndürecek
            router.post(route('course.video.complete', { video: selectedVideo.id }), {}, {
                preserveScroll: true,
                onFinish: () => {
                    setProcessing(false);
                },
            });
        }
    };

    return (
        <AuthenticatedLayout>
            <div className="mb-6">
                <Link href={route('dashboard')}>
                    <Button variant="ghost" size="sm" className="mb-4">
                        <ArrowLeft className="w-4 h-4 mr-2" />
                        Geri
                    </Button>
                </Link>
                <Card>
                    <CardContent className="pt-6">
                        <div className="space-y-2">
                            <div className="flex justify-between text-sm">
                                <span>Kategori İlerlemesi</span>
                                <span>{Math.round(progressPercentage)}%</span>
                            </div>
                            <Progress value={progressPercentage} />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div className="grid lg:grid-cols-3 gap-6">
                {/* Video Player */}
                <div className="lg:col-span-2">
                    <Card>
                        {selectedVideo ? (
                            <>
                                <CardHeader>
                                    <CardTitle>{selectedVideo.title}</CardTitle>
                                    <CardDescription>{selectedVideo.description}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <div className="aspect-video bg-black rounded-lg mb-4 flex items-center justify-center">
                                        <div className="text-white text-center">
                                            <PlayCircle className="w-16 h-16 mx-auto mb-4 opacity-50" />
                                            <p className="text-sm opacity-75">Video Player Placeholder</p>
                                            <p className="text-xs opacity-50 mt-1">{selectedVideo.url}</p>
                                        </div>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <div className="flex items-center gap-2">
                                            {selectedVideo.completed && (
                                                <CheckCircle2 className="w-5 h-5 text-green-600" />
                                            )}
                                            <span className="text-sm text-muted-foreground">
                                                Süre: {selectedVideo.duration}
                                            </span>
                                        </div>
                                        {!selectedVideo.completed && (
                                            <Button onClick={handleMarkComplete} disabled={processing}>
                                                {processing ? 'İşleniyor...' : 'Tamamlandı Olarak İşaretle'}
                                            </Button>
                                        )}
                                    </div>
                                </CardContent>
                            </>
                        ) : (
                            <CardContent className="py-20">
                                <div className="text-center text-muted-foreground">
                                    <PlayCircle className="w-16 h-16 mx-auto mb-4 opacity-30" />
                                    <p>İzlemek için bir video seçin</p>
                                </div>
                            </CardContent>
                        )}
                    </Card>
                </div>

                {/* Video List */}
                <div className="lg:col-span-1">
                    <Card>
                        <CardHeader>
                            <CardTitle>Video Listesi</CardTitle>
                            <CardDescription>
                                {videos.length} video mevcut
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-2 max-h-[600px] overflow-y-auto">
                                {videos.map((video) => (
                                    <button
                                        key={video.id}
                                        onClick={() => setSelectedVideo(video)}
                                        className={`w-full text-left p-3 rounded-lg border transition-all ${
                                            selectedVideo?.id === video.id
                                                ? 'border-primary bg-primary/5'
                                                : 'border-border hover:border-primary/50 hover:bg-secondary'
                                        }`}
                                    >
                                        <div className="flex items-start gap-3">
                                            <div className="flex-shrink-0 mt-1">
                                                {video.completed ? (
                                                    <CheckCircle2 className="w-5 h-5 text-green-600" />
                                                ) : (
                                                    <PlayCircle className="w-5 h-5 text-muted-foreground" />
                                                )}
                                            </div>
                                            <div className="flex-1 min-w-0">
                                                <p className="font-medium truncate">{video.title}</p>
                                                <p className="text-xs text-muted-foreground mt-1">
                                                    {video.duration}
                                                </p>
                                            </div>
                                        </div>
                                    </button>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
