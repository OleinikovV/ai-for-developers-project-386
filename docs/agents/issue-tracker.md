# Трекер задач: GitHub Issues

Задачи и спецификации проекта — issues репозитория [OleinikovV/ai-for-developers-project-386](https://github.com/OleinikovV/ai-for-developers-project-386/issues). Все операции выполнять через CLI `gh` (нужны `brew install gh` и `gh auth login`); репозиторий `gh` берёт из `git remote -v`.

## Команды

- **Прочитать задачу**: `gh issue view <номер> --json number,title,body,labels,comments`.
- **Список задач**: `gh issue list --state open --json number,title,body,labels,comments --jq '[.[] | {number, title, body, labels: [.labels[].name], comments: [.comments[].body]}]'` с фильтрами `--label` и `--state`.
- **Создать задачу**: `gh issue create --title "..." --body "..."`; многострочное тело — через heredoc.
- **Комментарий**: `gh issue comment <номер> --body "..."`.
- **Метки**: `gh issue edit <номер> --add-label "..."` / `--remove-label "..."`.
- **Закрыть**: сначала объяснение через `gh issue comment <номер> --body "..."`, затем `gh issue close <номер>`.

Номера issues и pull request на GitHub общие: `#42` может быть и тем и другим. Проверять через `gh pr view 42`, иначе `gh issue view 42`.

Создавать задачи только в этом репозитории, никогда — в `mattpocock/skills`. Перед первым `gh issue create` в сессии сверить цель с `gh repo view --json nameWithOwner`.

## Когда скил просит

- **«найти задачу» (fetch the relevant ticket)** — прочитать её, как в «Прочитать задачу». Ссылки на задачи искать в сообщениях коммитов: `#123`, `Closes #45`.
- **«опубликовать в трекер» (publish to the issue tracker)** — создать GitHub issue, только с согласия пользователя.

Pull request не считаются запросами на доработку.
