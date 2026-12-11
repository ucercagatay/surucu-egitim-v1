import { Link } from '@inertiajs/react';
import { useState, useEffect, useRef } from 'react';
import { ArrowLeft, Clock, CheckCircle2, XCircle, AlertCircle } from 'lucide-react';
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Progress } from '@/Components/ui/progress';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Quiz({ exam = null, questions = [] }) {
    const [currentQuestionIndex, setCurrentQuestionIndex] = useState(0);
    const [selectedAnswers, setSelectedAnswers] = useState({});
    const [showResults, setShowResults] = useState(false);
    const [timeLeft, setTimeLeft] = useState(exam?.time_limit ? exam.time_limit * 60 : 1800);
    const [quizStarted, setQuizStarted] = useState(false);
    const [result, setResult] = useState(null);
    const [submitting, setSubmitting] = useState(false);
    const [submitError, setSubmitError] = useState(null);
    // The timer callback outlives renders, so it reads the latest answers from a ref.
    const selectedAnswersRef = useRef(selectedAnswers);
    selectedAnswersRef.current = selectedAnswers;
    const submittedRef = useRef(false);

    useEffect(() => {
        if (quizStarted && !showResults && timeLeft > 0) {
            const timer = setInterval(() => {
                setTimeLeft((prev) => {
                    if (prev <= 1) {
                        handleFinishQuiz();
                        return 0;
                    }
                    return prev - 1;
                });
            }, 1000);

            return () => clearInterval(timer);
        }
    }, [quizStarted, showResults, timeLeft]);

    const formatTime = (seconds) => {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    };

    const handleStartQuiz = () => {
        setQuizStarted(true);
    };

    const handleSelectAnswer = (answerIndex) => {
        setSelectedAnswers({
            ...selectedAnswers,
            [currentQuestionIndex]: answerIndex,
        });
    };

    const handleNextQuestion = () => {
        if (currentQuestionIndex < questions.length - 1) {
            setCurrentQuestionIndex(currentQuestionIndex + 1);
        }
    };

    const handlePreviousQuestion = () => {
        if (currentQuestionIndex > 0) {
            setCurrentQuestionIndex(currentQuestionIndex - 1);
        }
    };

    // Grading happens on the server; the browser never receives the correct answers.
    const handleFinishQuiz = async () => {
        if (submittedRef.current) {
            return;
        }
        submittedRef.current = true;
        setSubmitting(true);
        setSubmitError(null);

        const answers = {};
        questions.forEach((question, index) => {
            const answer = selectedAnswersRef.current[index];
            answers[question.id] = answer === undefined ? null : answer;
        });

        try {
            const { data } = await window.axios.post(route('quiz.submit', exam.id), { answers });
            setResult(data);
            setShowResults(true);
        } catch (error) {
            submittedRef.current = false;
            setSubmitError(
                error.response?.data?.message || 'Sınav gönderilemedi. Lütfen tekrar deneyin.'
            );
        } finally {
            setSubmitting(false);
        }
    };

    const answeredCount = Object.keys(selectedAnswers).length;
    const progressPercentage = questions.length > 0 ? (answeredCount / questions.length) * 100 : 0;

    if (!quizStarted) {
        return (
            <AuthenticatedLayout>
                <div className="max-w-2xl mx-auto">
                    <Link href={route('dashboard')}>
                        <Button variant="ghost" size="sm" className="mb-4">
                            <ArrowLeft className="w-4 h-4 mr-2" />
                            Ana Sayfa
                        </Button>
                    </Link>
                    <Card className="text-center">
                        <CardHeader>
                            <div className="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <AlertCircle className="w-10 h-10 text-primary" />
                            </div>
                            <CardTitle className="text-2xl">{exam?.title || 'Sınav Moduna Hoş Geldiniz'}</CardTitle>
                            <CardDescription className="text-base">
                                {exam?.description || 'Gerçek bir sınav deneyimi yaşayın'}
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <div className="grid gap-4 text-left">
                                <div className="flex items-start gap-3">
                                    <CheckCircle2 className="w-5 h-5 text-green-600 mt-0.5" />
                                    <div>
                                        <p className="font-medium">Toplam Soru Sayısı</p>
                                        <p className="text-sm text-muted-foreground">{questions.length} soru</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3">
                                    <Clock className="w-5 h-5 text-primary mt-0.5" />
                                    <div>
                                        <p className="font-medium">Süre</p>
                                        <p className="text-sm text-muted-foreground">{exam?.time_limit || 30} dakika</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3">
                                    <AlertCircle className="w-5 h-5 text-orange-600 mt-0.5" />
                                    <div>
                                        <p className="font-medium">Dikkat</p>
                                        <p className="text-sm text-muted-foreground">
                                            Sınav başladığında geri sayım otomatik olarak başlayacaktır
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <Button onClick={handleStartQuiz} size="lg" className="w-full">
                                Sınava Başla
                            </Button>
                        </CardContent>
                    </Card>
                </div>
            </AuthenticatedLayout>
        );
    }

    if (showResults && result) {
        const correctCount = result.correct_count;
        const scorePercentage = result.score;
        const isPassed = result.passed;

        return (
            <AuthenticatedLayout>
                <div className="max-w-2xl mx-auto">
                    <Card className="text-center">
                        <CardHeader>
                            <div className={`w-20 h-20 ${isPassed ? 'bg-green-100' : 'bg-red-100'} rounded-full flex items-center justify-center mx-auto mb-4`}>
                                {isPassed ? (
                                    <CheckCircle2 className="w-10 h-10 text-green-600" />
                                ) : (
                                    <XCircle className="w-10 h-10 text-red-600" />
                                )}
                            </div>
                            <CardTitle className="text-2xl">
                                {isPassed ? 'Tebrikler! Başarılı' : 'Başarısız'}
                            </CardTitle>
                            <CardDescription>
                                {isPassed 
                                    ? 'Sınavı başarıyla tamamladınız' 
                                    : 'Maalesef sınavı geçemediniz. Tekrar deneyebilirsiniz.'}
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <div className="text-center">
                                <div className="text-5xl font-bold text-primary mb-2">
                                    {correctCount}/{result.total_questions}
                                </div>
                                <p className="text-muted-foreground">Doğru Cevap</p>
                            </div>

                            <div>
                                <div className="flex justify-between text-sm mb-2">
                                    <span>Başarı Oranı</span>
                                    <span>{Math.round(scorePercentage)}%</span>
                                </div>
                                <Progress value={scorePercentage} />
                            </div>

                            <div className="pt-4 space-y-2">
                                <Link href={route('dashboard')}>
                                    <Button className="w-full">
                                        Ana Sayfaya Dön
                                    </Button>
                                </Link>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </AuthenticatedLayout>
        );
    }

    const currentQuestion = questions[currentQuestionIndex];

    return (
        <AuthenticatedLayout>
            <div className="mb-6">
                <Card>
                    <CardContent className="pt-6">
                        <div className="flex items-center justify-between mb-4">
                            <div>
                                <h1 className="text-xl">Sınav Modu</h1>
                                <p className="text-sm text-muted-foreground">
                                    Soru {currentQuestionIndex + 1} / {questions.length}
                                </p>
                            </div>
                            <div className="flex items-center gap-2 bg-primary/10 px-4 py-2 rounded-lg">
                                <Clock className="w-5 h-5" />
                                <span className="text-lg font-mono">{formatTime(timeLeft)}</span>
                            </div>
                        </div>
                        <div className="space-y-2">
                            <div className="flex justify-between text-sm">
                                <span>İlerleme</span>
                                <span>{answeredCount}/{questions.length} cevaplandı</span>
                            </div>
                            <Progress value={progressPercentage} />
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div className="max-w-3xl mx-auto space-y-6">
                {/* Question */}
                <Card>
                    <CardHeader>
                        <div className="flex items-center gap-2 text-sm text-muted-foreground mb-2">
                            <span className="bg-primary/10 text-primary px-3 py-1 rounded-full">
                                {currentQuestion?.category}
                            </span>
                        </div>
                        <CardTitle className="text-xl" dangerouslySetInnerHTML={{ __html: currentQuestion?.question_html || currentQuestion?.question }} />
                    </CardHeader>
                    <CardContent>
                        {/* Soru Görseli */}
                        {currentQuestion?.image && (
                            <div className="mb-4">
                                <img 
                                    src={currentQuestion.image} 
                                    alt="Soru görseli" 
                                    className="w-full rounded-lg border"
                                />
                            </div>
                        )}
                        
                        <div className="space-y-3">
                            {currentQuestion?.options.map((option, index) => (
                                <button
                                    key={index}
                                    onClick={() => handleSelectAnswer(index)}
                                    className={`w-full text-left p-4 rounded-lg border-2 transition-all ${
                                        selectedAnswers[currentQuestionIndex] === index
                                            ? 'border-primary bg-primary/5'
                                            : 'border-border hover:border-primary/50 hover:bg-secondary'
                                    }`}
                                >
                                    <div className="flex items-start gap-3">
                                        <div className={`w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0 mt-0.5 ${
                                            selectedAnswers[currentQuestionIndex] === index
                                                ? 'border-primary bg-primary'
                                                : 'border-muted-foreground'
                                        }`}>
                                            {selectedAnswers[currentQuestionIndex] === index && (
                                                <CheckCircle2 className="w-4 h-4 text-white" />
                                            )}
                                        </div>
                                        <div className="flex-1">
                                            <span>{option}</span>
                                            {/* Cevap Görseli */}
                                            {currentQuestion?.option_images?.[index] && (
                                                <div className="mt-2">
                                                    <img 
                                                        src={currentQuestion.option_images[index]} 
                                                        alt={`Cevap ${String.fromCharCode(65 + index)} görseli`}
                                                        className="max-w-full h-auto rounded border"
                                                    />
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                </button>
                            ))}
                        </div>
                    </CardContent>
                </Card>

                {/* Navigation */}
                <Card>
                    <CardContent className="pt-6">
                        <div className="flex items-center justify-between gap-4">
                            <Button
                                onClick={handlePreviousQuestion}
                                disabled={currentQuestionIndex === 0}
                                variant="outline"
                            >
                                Önceki Soru
                            </Button>

                            {currentQuestionIndex === questions.length - 1 ? (
                                <Button
                                    onClick={handleFinishQuiz}
                                    disabled={(answeredCount < questions.length && timeLeft > 0) || submitting}
                                    className="ml-auto"
                                >
                                    {submitting ? 'Gönderiliyor...' : 'Sınavı Bitir'}
                                </Button>
                            ) : (
                                <Button
                                    onClick={handleNextQuestion}
                                    className="ml-auto"
                                >
                                    Sonraki Soru
                                </Button>
                            )}
                        </div>
                        {submitError && (
                            <p className="text-destructive text-sm mt-4">{submitError}</p>
                        )}
                    </CardContent>
                </Card>

                {/* Question Grid */}
                <Card>
                    <CardHeader>
                        <CardTitle className="text-sm">Soru Haritası</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-8 gap-2">
                            {questions.map((_, index) => (
                                <button
                                    key={index}
                                    onClick={() => setCurrentQuestionIndex(index)}
                                    className={`aspect-square rounded-lg border-2 flex items-center justify-center transition-all ${
                                        currentQuestionIndex === index
                                            ? 'border-primary bg-primary text-white'
                                            : selectedAnswers[index] !== undefined
                                            ? 'border-green-500 bg-green-50'
                                            : 'border-border hover:border-primary/50'
                                    }`}
                                >
                                    <span className="text-sm">{index + 1}</span>
                                </button>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AuthenticatedLayout>
    );
}
