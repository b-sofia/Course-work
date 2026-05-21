<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use App\Models\Answer_user;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Quiz;
use Illuminate\Support\Facades\DB;
use App\Models\Application;

class AdminDataQuizController extends Controller
{
    /**
     * Отображение списка ресурсов.
     */
    public function index()
    {
        return view('admin.dataquiz.index', [
            'app' => Application::all(),
            'title' => 'Управление викторинами',
            'allQuiz' => Quiz::latest()->paginate(10)
        ]);
    }

    /**
     * Сохранение нового ресурса в хранилище.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required|max:255|min:100',
        ]);

        $validated['slug'] = encrypt(date('Y-m-d H i s'));

        Quiz::create($validated);
        return redirect('/admin/data-quiz')->with('quizSuccess', 'Викторина успешно добавлена!');
    }

    /**
     * Отображение указанного ресурса.
     */
    public function show(Quiz $quiz)
    {
        return view('admin.dataquiz.show', [
            'app' => Application::all(),
            'title' => 'Вопросы и ответы викторины',
            'code' =>  $quiz->slug,
            'titleQuiz' => $quiz->title,
            'questions' => $quiz->question()->with(['answer', 'quiz'])->latest()->paginate(10)
        ]);
    }

    public function addquestion(Quiz $quiz)
    {
        $questions = $quiz->question->where('quiz_id', $quiz->id)->first();
        if ($questions) {
            $answerUserCount = Answer_user::where('question_id', $questions->id)->count();
            if ($answerUserCount > 0) {
                return redirect('/admin/data-quiz/q&a/' . $quiz->slug)->with('updateQuestionError', 'Данные викторины используются пользователями!');
                exit;
            }
        }

        $validated = Request()->validate([
            'question' => 'Required',
            'score' => 'Required|numeric|min:1|max:100',
            'option.1' => 'Required|max:255',
            'option.2' => 'Required|max:255',
            'option.3' => 'Required|max:255',
            'option.4' => 'Required|max:255',
            'correctAnswer' => 'Required|in:1,2,3,4'
        ], [
            'option.1.required' => 'Поле вариант 1 обязательно для заполнения.',
            'option.1.max' => 'Поле вариант 1 не должно превышать 255 символов.',
            'option.2.required' => 'Поле вариант 2 обязательно для заполнения.',
            'option.2.max' => 'Поле вариант 2 не должно превышать 255 символов.',
            'option.3.required' => 'Поле вариант 3 обязательно для заполнения.',
            'option.3.max' => 'Поле вариант 3 не должно превышать 255 символов.',
            'option.4.required' => 'Поле вариант 4 обязательно для заполнения.',
            'option.4.max' => 'Поле вариант 4 не должно превышать 255 символов.',
        ]);

        // транзакция базы данных
        DB::beginTransaction();
        try {
            // вставка вопроса
            $newRecordQuestion = Question::create([
                'quiz_id' => $quiz->id,
                'question' => $validated['question'],
                'score' => $validated['score']
            ]);

            $question_id = $newRecordQuestion->id; // получаем id только что вставленного вопроса

            // цикл по вариантам ответов
            foreach (Request()->option as $index => $opsi) {
                $correct = 0;
                if ($index == Request()->correctAnswer) {
                    $correct = 1;
                }

                Answer::create([
                    'question_id' => $question_id,
                    'answer' => $opsi,
                    'correct' => $correct
                ]);
            }
            DB::commit();
            return redirect('/admin/data-quiz/q&a/' . $quiz->slug)->with('questionSuccess', 'Вопрос успешно добавлен!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/admin/data-quiz/q&a/' . $quiz->slug)->with('questionFailed', 'Упс.. Произошла ошибка!');
        }
    }

    /**
     * Обновление указанного ресурса в хранилище.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'titleQuiz' => 'required|max:255',
            'descriptionQuiz' => 'required|max:255|min:100',
        ], [
            'titleQuiz.required' => 'Поле название обязательно для заполнения.',
            'titleQuiz.max' => 'Поле название не должно превышать 255 символов.',
            'descriptionQuiz.required' => 'Поле описание обязательно для заполнения.',
            'descriptionQuiz.max' => 'Поле описание не должно превышать 255 символов.',
        ]);

        $validated['title'] = $validated['titleQuiz'];
        $validated['description'] = $validated['descriptionQuiz'];
        unset($validated['titleQuiz']);
        unset($validated['descriptionQuiz']);

        Quiz::where('slug', $request->codeQuiz)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description']
            ]);
        return back()->with('updateQuizSuccess', 'Викторина успешно обновлена!');
    }


    // обновление вопроса
    public function updatequestion(Request $request)
    {
        $validated = $request->validate([
            'editQuestion' => 'Required',
            'editScore' => 'Required|numeric|min:1|max:100',
            'editOption.1' => 'Required|max:255',
            'editOption.2' => 'Required|max:255',
            'editOption.3' => 'Required|max:255',
            'editOption.4' => 'Required|max:255',
            'editCorrectAnswer' => 'Required|in:1,2,3,4'
        ], [
            'editCorrectAnswer.required' => 'Поле правильный ответ обязательно для заполнения.',
            'editQuestion.required' => 'Поле вопрос обязательно для заполнения.',
            'editScore.required' => 'Поле балл обязательно для заполнения.',
            'editScore.min' => 'Поле балл должно быть не менее 1.',
            'editScore.max' => 'Поле балл не должно превышать 100.',
            'editOption.1.required' => 'Поле вариант 1 обязательно для заполнения.',
            'editOption.1.max' => 'Поле вариант 1 не должно превышать 255 символов.',
            'editOption.2.required' => 'Поле вариант 2 обязательно для заполнения.',
            'editOption.2.max' => 'Поле вариант 2 не должно превышать 255 символов.',
            'editOption.3.required' => 'Поле вариант 3 обязательно для заполнения.',
            'editOption.3.max' => 'Поле вариант 3 не должно превышать 255 символов.',
            'editOption.4.required' => 'Поле вариант 4 обязательно для заполнения.',
            'editOption.4.max' => 'Поле вариант 4 не должно превышать 255 символов.',
        ]);

        $validated['question'] = $validated['editQuestion'];
        $validated['score'] = $validated['editScore'];
        unset($validated['editQuestion']);
        unset($validated['editScore']);

        $quizID = Question::find(decrypt($request->codeQuestion))->quiz_id;
        $quiz = Quiz::find($quizID);
        $slugUrl = $quiz->slug;
        $answerUserCount = Answer_user::where('question_id', decrypt($request->codeQuestion))->count();
        if ($answerUserCount > 0) {
            return redirect('/admin/data-quiz/q&a/' . $slugUrl)->with('updateQuestionError', 'Данные вопроса используются пользователями!');
            exit;
        }
        // транзакция базы данных
        DB::beginTransaction();
        try {
            $question_id = decrypt($request->codeQuestion);
            // обновление вопроса
            Question::where('id', $question_id)
                ->update([
                    'question' => $validated['question'],
                    'score' => $validated['score']
                ]);

            // удаление старых ответов
            Answer::where('question_id', $question_id)->delete();

            // цикл по новым вариантам ответов
            foreach ($request->editOption as $index => $opsi) {
                $correct = 0;
                if ($index == $request->editCorrectAnswer) {
                    $correct = 1;
                }

                Answer::create([
                    'question_id' => $question_id,
                    'answer' => $opsi,
                    'correct' => $correct
                ]);
            }
            DB::commit();
            return back()->with('updateQuestionSuccess', 'Вопрос успешно обновлён!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('editQuestionFailed', 'Упс.. Произошла ошибка!');
        }
    }

    /**
     * Удаление указанного ресурса из хранилища.
     */
    public function destroy(Quiz $quiz)
    {

        $questions = Question::with(['answer_user'])->where('quiz_id', $quiz->id)->get();
        $deleteQuizError = false;
        foreach ($questions as $question) {
            $answerUserCount = Answer_user::where('question_id', $question->id)->count();
            if ($answerUserCount === 0) {
                Answer::where('question_id', $question->id)->delete();
            } else {
                $deleteQuizError = true;
            }
        }
        if ($deleteQuizError) {
            return back()->with('deleteQuizError', 'Данные викторины используются пользователями!');
            exit;
        }
        Question::where('quiz_id', $quiz->id)->delete();
        Quiz::destroy($quiz->id);
        return back()->with('deleteQuizSuccess', 'Викторина успешно удалена!');
    }

    public function destroyquestion(Question $question)
    {
        $answerUserCount = Answer_user::where('question_id', $question->id)->count();
        if ($answerUserCount === 0) {
            Answer::where('question_id', $question->id)->delete();
        } else {
            return redirect('/admin/data-quiz/q&a/' . $question->quiz->slug)->with('deleteQuestionError', 'Данные вопроса используются пользователями!');
            exit;
        }
        Question::destroy($question->id);
        return back()->with('deleteQuestion', 'Вопрос успешно удалён!');
    }

    // ajax редактирование вопроса
    public function getanswer(Request $request)
    {
        $id = decrypt($request->id);
        $data = Answer::where('question_id', $id)->get();
        return $data;
    }

    public function search()
    {
        if (request('q') === null) {
            return redirect('/admin/data-quiz');
            exit;
        }
        return view('admin.dataquiz.search', [
            'app' => Application::all(),
            'title' => 'Управление викторинами',
            'allQuiz' => Quiz::latest()->searching(request('q'))->paginate(10)
        ]);
    }
    public function searchquestion(Quiz $quiz)
    {
        if (request('q') === null) {
            return redirect('/admin/data-quiz/q&a/' . $quiz->slug);
            exit;
        }

        return view('admin.dataquiz.searchquestion', [
            'app' => Application::all(),
            'title' => 'Вопросы и ответы викторины',
            'code' =>  $quiz->slug,
            'titleQuiz' => $quiz->title,
            'questions' => $quiz->question()->with(['answer', 'quiz'])->latest()->searching(request('q'))->paginate(10)
        ]);
    }
}
