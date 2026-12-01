document.addEventListener('DOMContentLoaded', function() {
  // ============================================
  // ИНИЦИАЛИЗАЦИЯ И ПЕРЕМЕННЫЕ
  // ============================================

  const stepForm = document.querySelector('.step-form');
  if (!stepForm) return;

  // Элементы формы
  const stepFormTabs = stepForm.querySelectorAll('.step-form-tab');
  const stepFormContent = stepForm.querySelectorAll('.step-form-content-item');
  const stepFormContentWrapper = stepForm.querySelector('.step-form-content');
  const stepFormDescriptions = stepForm.querySelectorAll('.step-form-description-item');
  const stepFormSuccess = stepForm.querySelector('.step-form-success');
  const stepFormButtons = stepForm.querySelector('.step-form-buttons');
  const backButton = stepForm.querySelector('.step-form-back');
  const nextButton = stepForm.querySelector('.step-form-next');
  const submitButton = stepForm.querySelector('input[type="submit"]') ||
    stepForm.querySelector('button[type="submit"]') ||
    stepForm.querySelector('.wpcf7-submit');
  const wpcf7Form = stepForm.closest('form') || stepForm.querySelector('form');

  // Ключи для localStorage
  const storageKey = 'step-form-cache-' + (window.location.pathname + window.location.search).replace(/[^a-zA-Z0-9]/g, '-');
  const stepStorageKey = storageKey + '-current-step';

  // Состояние формы
  let currentStep = 1;
  const totalSteps = stepFormContent.length;
  let saveTimeout = null;
  let isSubmitting = false;

  // ============================================
  // ФУНКЦИИ РАБОТЫ С LOCALSTORAGE (КЭШИРОВАНИЕ)
  // ============================================

  /**
   * Debounce для сохранения данных (задержка 500ms)
   */
  function debouncedSave() {
    if (saveTimeout) {
      clearTimeout(saveTimeout);
    }
    saveTimeout = setTimeout(function() {
      saveFormData();
    }, 500);
  }

  /**
   * Сохранение данных формы в localStorage
   */
  function saveFormData() {
    if (!wpcf7Form) return;

    // Не сохраняем данные во время отправки формы, чтобы не затронуть nonce
    if (isSubmitting) return;

    const formData = {};
    const formElements = wpcf7Form.querySelectorAll('input, textarea, select');

    formElements.forEach(function(element) {
      // Пропускаем кнопки
      if (element.type === 'submit' || element.type === 'button') {
        return;
      }

      // Пропускаем ВСЕ скрытые поля (включая nonce и другие служебные поля CF7)
      if (element.type === 'hidden') {
        return;
      }

      const name = element.name;
      if (!name) return;

      // Пропускаем поля, которые начинаются с подчеркивания (служебные поля CF7)
      if (name.indexOf('_') === 0) {
        return;
      }

      // Пропускаем поля acceptance (чекбоксы согласия)
      if (element.type === 'checkbox') {
        const acceptanceField = element.closest('.wpcf7-form-acceptance');
        if (acceptanceField) {
          return;
        }
      }

      if (element.type === 'radio') {
        // Для радио обрабатываем все элементы с одинаковым именем
        if (!formData.hasOwnProperty(name)) {
          const radioGroup = wpcf7Form.querySelectorAll('input[type="radio"][name="' + name + '"]');
          let checkedValue = '';
          radioGroup.forEach(function(radio) {
            if (radio.checked) {
              checkedValue = radio.value;
            }
          });
          formData[name] = checkedValue;
        }
      } else if (element.type === 'checkbox') {
        // Пропускаем acceptance чекбоксы (уже проверено выше, но для безопасности)
        const acceptanceField = element.closest('.wpcf7-form-acceptance');
        if (acceptanceField) {
          return;
        }

        // Для обычных чекбоксов сохраняем массив значений
        if (!formData.hasOwnProperty(name)) {
          const checkboxGroup = wpcf7Form.querySelectorAll('input[type="checkbox"][name="' + name + '"]');
          formData[name] = [];
          checkboxGroup.forEach(function(checkbox) {
            // Пропускаем acceptance чекбоксы
            const isAcceptance = checkbox.closest('.wpcf7-form-acceptance');
            if (!isAcceptance && checkbox.checked) {
              formData[name].push(checkbox.value);
            }
          });
        }
      } else if (element.type === 'file') {
        // Файлы не сохраняем в localStorage, но можем сохранить информацию о них
        // если они уже были загружены (для CF7 это сложнее, пропускаем)
      } else {
        formData[name] = element.value;
      }
    });

    try {
      localStorage.setItem(storageKey, JSON.stringify(formData));
      localStorage.setItem(stepStorageKey, currentStep.toString());
      // Устанавливаем время последнего сохранения
      localStorage.setItem(storageKey + '-timestamp', Date.now().toString());
    } catch (e) {
      console.warn('Не удалось сохранить данные формы:', e);
    }
  }

  /**
   * Восстановление данных формы из localStorage
   */
  function restoreFormData() {
    if (!wpcf7Form) return;

    try {
      const savedData = localStorage.getItem(storageKey);
      const savedStep = localStorage.getItem(stepStorageKey);

      if (!savedData) return;

      const formData = JSON.parse(savedData);

      // Восстанавливаем данные полей
      Object.keys(formData).forEach(function(name) {
        // Пропускаем служебные поля (начинающиеся с подчеркивания)
        if (name.indexOf('_') === 0) {
          return;
        }

        const elements = wpcf7Form.querySelectorAll('[name="' + name + '"]');

        elements.forEach(function(element) {
          // Пропускаем скрытые поля и служебные элементы
          if (element.type === 'hidden' || element.type === 'submit' || element.type === 'button') {
            return;
          }

          // Пропускаем acceptance поля (чекбоксы согласия)
          if (element.type === 'checkbox') {
            const acceptanceField = element.closest('.wpcf7-form-acceptance');
            if (acceptanceField) {
              return;
            }
          }

          // Восстанавливаем значения без триггера событий, чтобы не затронуть nonce
          // События будут триггериться естественным образом при взаимодействии пользователя
          if (element.type === 'radio') {
            if (element.value === formData[name]) {
              element.checked = true;
            }
          } else if (element.type === 'checkbox') {
            if (Array.isArray(formData[name]) && formData[name].includes(element.value)) {
              element.checked = true;
            }
          } else if (element.type !== 'file') {
            element.value = formData[name] || '';
          }
        });
      });

      // Восстанавливаем текущий шаг
      if (savedStep) {
        const step = parseInt(savedStep);
        if (step >= 1 && step <= totalSteps) {
          currentStep = step;
          switchStep(step);
        }
      }
    } catch (e) {
      console.warn('Не удалось восстановить данные формы:', e);
    }
  }

  /**
   * Очистка кэша формы
   */
  function clearFormCache() {
    try {
      localStorage.removeItem(storageKey);
      localStorage.removeItem(stepStorageKey);
      localStorage.removeItem(storageKey + '-timestamp');
    } catch (e) {
      console.warn('Не удалось очистить кэш формы:', e);
    }
  }

  // ============================================
  // ФУНКЦИИ НАВИГАЦИИ ПО ШАГАМ
  // ============================================

  /**
   * Переключение на указанный шаг
   */
  function switchStep(step) {
    if (step < 1 || step > totalSteps) return;

    currentStep = step;

    // Обновление табов
    stepFormTabs.forEach((tab, index) => {
      const tabStep = parseInt(tab.getAttribute('data-step'));
      tab.classList.remove('step-form-tab--active');

      // Отмечаем завершенные шаги
      if (tabStep < currentStep) {
        tab.classList.add('step-form-tab--completed');
      } else {
        tab.classList.remove('step-form-tab--completed');
      }

      if (tabStep === currentStep) {
        tab.classList.add('step-form-tab--active');
      }
    });

    // Обновление контента шагов
    stepFormContent.forEach((content, index) => {
      const contentStep = parseInt(content.getAttribute('data-step'));
      content.classList.remove('step-form-content-item--active');
      if (contentStep === currentStep) {
        content.classList.add('step-form-content-item--active');
      }
    });

    // Обновление описаний
    stepFormDescriptions.forEach((description, index) => {
      const descStep = parseInt(description.getAttribute('data-step'));
      description.style.display = descStep === currentStep ? 'block' : 'none';
    });

    // Обновление кнопок
    updateButtons();

    // Сохраняем текущий шаг
    saveFormData();
  }

  /**
   * Обновление видимости кнопок навигации
   */
  function updateButtons() {
    // Кнопка "Назад"
    if (backButton) {
      if (currentStep === 1) {
        backButton.style.display = 'none';
      } else {
        backButton.style.display = 'inline-block';
      }
    }

    // Кнопка "Продолжить"
    if (nextButton) {
      if (currentStep === totalSteps) {
        nextButton.style.display = 'none';
      } else {
        nextButton.style.display = 'inline-block';
      }
    }

    // Кнопка "Отправить"
    if (submitButton) {
      if (currentStep === totalSteps) {
        submitButton.style.display = 'inline-block';
      } else {
        submitButton.style.display = 'none';
      }
    }
  }

  // ============================================
  // ФУНКЦИИ ВАЛИДАЦИИ ПОЛЕЙ
  // ============================================

  /**
   * Очистка всех подсветок ошибок в полях
   */
  function clearFieldErrors(fields) {
    fields.forEach(function(field) {
      field.classList.remove('step-form-field--invalid');
      const existingError = field.querySelector('.step-form-field-error-message');
      if (existingError) {
        existingError.remove();
      }
    });
  }

  /**
   * Добавление сообщения об ошибке к полю
   */
  function addFieldError(field, message) {
    field.classList.add('step-form-field--invalid');

    const errorElement = document.createElement('div');
    errorElement.className = 'step-form-field-error-message';
    errorElement.textContent = message;

    const lastChild = field.lastElementChild;
    if (lastChild) {
      field.insertBefore(errorElement, lastChild.nextSibling);
    } else {
      field.appendChild(errorElement);
    }
  }

  /**
   * Проверка текстовых полей
   */
  function validateTextFields(field) {
    const textInputs = field.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], textarea');
    let isEmpty = true;
    let isValid = true;

    textInputs.forEach(function(input) {
      if (input.value && input.value.trim() !== '') {
        isEmpty = false;

        // Проверка email
        if (input.type === 'email') {
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailRegex.test(input.value)) {
            isValid = false;
          }
        }

        // Проверка телефона
        if (input.type === 'tel') {
          const phoneRegex = /^[\d\s\+\-\(\)]+$/;
          if (!phoneRegex.test(input.value)) {
            isValid = false;
          }
        }
      }
    });

    return { isEmpty: isEmpty, isValid: isValid };
  }

  /**
   * Проверка радио-кнопок
   */
  function validateRadioButtons(field) {
    const radioGroups = field.querySelectorAll('.wpcf7-radio');
    let isEmpty = true;
    let isValid = true;

    radioGroups.forEach(function(radioGroup) {
      const radios = radioGroup.querySelectorAll('input[type="radio"]');
      let radioChecked = false;

      radios.forEach(function(radio) {
        if (radio.checked) {
          radioChecked = true;
          isEmpty = false;
        }
      });

      if (!radioChecked && radios.length > 0) {
        isValid = false;
      }
    });

    return { isEmpty: isEmpty, isValid: isValid };
  }

  /**
   * Проверка чекбоксов (acceptance)
   */
  function validateCheckboxes(field) {
    const checkboxes = field.querySelectorAll('.wpcf7-checkbox input[type="checkbox"]');
    let isEmpty = true;
    let isValid = true;

    if (checkboxes.length > 0) {
      let checkboxChecked = false;

      checkboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
          checkboxChecked = true;
          isEmpty = false;
        }
      });

      // Для acceptance полей проверяем обязательность
      if (!checkboxChecked) {
        const acceptanceField = field.closest('.wpcf7-form-acceptance');
        if (acceptanceField) {
          isValid = false;
        }
      }
    }

    return { isEmpty: isEmpty, isValid: isValid };
  }

  /**
   * Получение сообщения об ошибке для поля
   */
  function getErrorMessage(field, isEmpty, isValid) {
    if (isEmpty) {
      return 'Заполните это поле';
    }

    if (!isValid) {
      const emailInput = field.querySelector('input[type="email"]');
      const telInput = field.querySelector('input[type="tel"]');

      if (emailInput) {
        return 'Введите корректный email адрес';
      }
      if (telInput) {
        return 'Введите корректный номер телефона';
      }
      return 'Проверьте правильность заполнения';
    }

    return 'Заполните это поле';
  }

  /**
   * Валидация полей текущего шага (визуальная индикация)
   * @returns {boolean} true если нет ошибок
   */
  function validateCurrentStep() {
    const currentStepContent = stepForm.querySelector('.step-form-content-item[data-step="' + currentStep + '"]');
    if (!currentStepContent) return true;

    const fields = currentStepContent.querySelectorAll('.step-form-field');
    let hasErrors = false;

    // Очищаем все подсветки ошибок
    clearFieldErrors(fields);

    // Проверяем каждое поле
    fields.forEach(function(field) {
      const legend = field.querySelector('.step-form-field-legend');
      if (!legend) return;

      let isEmpty = true;
      let isValid = true;

      // Проверяем текстовые поля
      const textValidation = validateTextFields(field);
      if (!textValidation.isEmpty) isEmpty = false;
      if (!textValidation.isValid) isValid = false;

      // Проверяем поля даты
      const dateInputs = field.querySelectorAll('input[type="date"]');
      dateInputs.forEach(function(input) {
        if (input.value && input.value.trim() !== '') {
          isEmpty = false;
        }
      });

      // Проверяем радио-кнопки
      const radioValidation = validateRadioButtons(field);
      if (!radioValidation.isEmpty) isEmpty = false;
      if (!radioValidation.isValid) isValid = false;

      // Проверяем чекбоксы
      const checkboxValidation = validateCheckboxes(field);
      if (!checkboxValidation.isEmpty) isEmpty = false;
      if (!checkboxValidation.isValid) isValid = false;

      // Проверяем файловые поля (только для шага 2)
      if (currentStep === 2) {
        const fileInputs = field.querySelectorAll('input[type="file"]');
        fileInputs.forEach(function(fileInput) {
          if (fileInput.files && fileInput.files.length > 0) {
            isEmpty = false;
          }
        });
      }

      // Если поле пустое или невалидное, подсвечиваем его
      if (isEmpty || !isValid) {
        const errorMessage = getErrorMessage(field, isEmpty, isValid);
        addFieldError(field, errorMessage);
        hasErrors = true;
      }
    });

    return !hasErrors;
  }

  /**
   * Снятие подсветки ошибок при исправлении поля
   */
  function removeInvalidHighlight(field) {
    if (field) {
      const stepField = field.closest('.step-form-field');
      if (stepField) {
        stepField.classList.remove('step-form-field--invalid');
        // Удаляем сообщение об ошибке
        const errorMessage = stepField.querySelector('.step-form-field-error-message');
        if (errorMessage) {
          errorMessage.remove();
        }
      }
    }
  }

  // ============================================
  // ФУНКЦИИ ВАЛИДАЦИИ ЛАТИНИЦЫ
  // ============================================

  /**
   * Инициализация валидации для полей с data-input-type="latin"
   * Разрешает ввод только латинских символов
   */
  function initLatinInputValidation() {
    if (!wpcf7Form) return;

    // Находим все элементы с data-input-type="latin"
    const latinInputContainers = stepForm.querySelectorAll('[data-input-type="latin"]');

    latinInputContainers.forEach(function(container) {
      // Находим все input и textarea внутри контейнера
      const inputs = container.querySelectorAll('input[type="text"], input[type="email"], textarea');

      inputs.forEach(function(input) {
        // Регулярное выражение: разрешаем только латиницу, цифры, пробелы и основные знаки препинания
        const latinRegex = /^[a-zA-Z0-9\s.,;:!?'"()\[\]{}\-@#$%&*+=/\\|_~`]*$/;

        // Обработчик ввода - блокируем нелатинские символы
        input.addEventListener('input', function(e) {
          const value = this.value;
          let filteredValue = '';

          for (let i = 0; i < value.length; i++) {
            const char = value[i];
            // Разрешаем только латиницу, цифры, пробелы и основные знаки препинания
            if (/[a-zA-Z0-9\s.,;:!?'"()\[\]{}\-@#$%&*+=/\\|_~`]/.test(char)) {
              filteredValue += char;
            }
          }

          // Если значение изменилось, обновляем поле
          if (filteredValue !== value) {
            const cursorPosition = this.selectionStart - (value.length - filteredValue.length);
            this.value = filteredValue;
            // Восстанавливаем позицию курсора
            this.setSelectionRange(cursorPosition, cursorPosition);
          }
        });

        // Обработчик вставки из буфера обмена
        input.addEventListener('paste', function(e) {
          e.preventDefault();
          const pastedText = (e.clipboardData || window.clipboardData).getData('text');
          let filteredText = '';

          for (let i = 0; i < pastedText.length; i++) {
            const char = pastedText[i];
            if (/[a-zA-Z0-9\s.,;:!?'"()\[\]{}\-@#$%&*+=/\\|_~`]/.test(char)) {
              filteredText += char;
            }
          }

          // Вставляем отфильтрованный текст
          const start = this.selectionStart;
          const end = this.selectionEnd;
          const currentValue = this.value;
          this.value = currentValue.substring(0, start) + filteredText + currentValue.substring(end);
          this.setSelectionRange(start + filteredText.length, start + filteredText.length);

          // Триггерим событие input для сохранения
          this.dispatchEvent(new Event('input', { bubbles: true }));
        });

        // Обработчик нажатия клавиш - дополнительная защита
        input.addEventListener('keypress', function(e) {
          // Разрешаем служебные клавиши (Backspace, Delete, Tab, стрелки и т.д.)
          if (e.ctrlKey || e.metaKey || e.altKey) {
            return true;
          }

          // Получаем символ из события
          const char = e.key || String.fromCharCode(e.which || e.keyCode);

          // Если это служебная клавиша (длина больше 1 символа), разрешаем
          if (char.length > 1) {
            return true;
          }

          // Блокируем нелатинские символы
          if (!/[a-zA-Z0-9\s.,;:!?'"()\[\]{}\-@#$%&*+=/\\|_~`]/.test(char)) {
            e.preventDefault();
            return false;
          }
        });
      });
    });
  }

  // ============================================
  // ФУНКЦИИ ОТОБРАЖЕНИЯ СООБЩЕНИЯ ОБ УСПЕХЕ
  // ============================================

  /**
   * Показать сообщение об успешной отправке формы
   */
  function showSuccessMessage() {
    // Скрываем контент формы
    if (stepFormContentWrapper) {
      stepFormContentWrapper.classList.add('step-form-content--hidden');
    }

    // Скрываем кнопки навигации
    if (stepFormButtons) {
      stepFormButtons.style.display = 'none';
    }

    // Показываем сообщение об успехе
    if (stepFormSuccess) {
      stepFormSuccess.classList.add('step-form-success--visible');
    }
  }

  // ============================================
  // ОБРАБОТЧИКИ СОБЫТИЙ
  // ============================================

  /**
   * Обработчик кнопки "Назад"
   */
  if (backButton) {
    backButton.addEventListener('click', function(e) {
      e.preventDefault();
      if (currentStep > 1) {
        switchStep(currentStep - 1);
      }
    });
  }

  /**
   * Обработчик кнопки "Продолжить"
   */
  if (nextButton) {
    nextButton.addEventListener('click', function(e) {
      e.preventDefault();
      // Валидируем текущий шаг (только для визуальной индикации)
      validateCurrentStep();
      // Переходим на следующий шаг независимо от результата валидации
      if (currentStep < totalSteps) {
        switchStep(currentStep + 1);
      }
    });
  }

  /**
   * Обработчики событий формы для сохранения данных
   */
  if (wpcf7Form) {
    // Сохранение при вводе текста
    wpcf7Form.addEventListener('input', function(e) {
      if (e.target.type !== 'submit' && e.target.type !== 'button') {
        debouncedSave();
        removeInvalidHighlight(e.target);
      }
    }, true);

    // Сохранение при изменении полей
    wpcf7Form.addEventListener('change', function(e) {
      if (e.target.type === 'file') {
        removeInvalidHighlight(e.target);
      } else if (e.target.type !== 'submit' && e.target.type !== 'button') {
        debouncedSave();
        removeInvalidHighlight(e.target);
      }
    }, true);

    // Сохранение при выборе радио и чекбоксов
    wpcf7Form.addEventListener('click', function(e) {
      if (e.target.type === 'radio' || e.target.type === 'checkbox') {
        debouncedSave();
        removeInvalidHighlight(e.target);
      }
    }, true);

    // Обработка отправки формы
    wpcf7Form.addEventListener('submit', function(e) {
      // Устанавливаем флаг, чтобы не сохранять данные во время отправки
      isSubmitting = true;

      // Сбрасываем флаг через 5 секунд (на случай ошибки)
      setTimeout(function() {
        isSubmitting = false;
      }, 5000);

      // Проверяем результат отправки
      setTimeout(function() {
        const formStatus = wpcf7Form.querySelector('.wpcf7-response-output');
        if (formStatus && formStatus.classList.contains('wpcf7-mail-sent-ok')) {
          clearFormCache();
          showSuccessMessage();
          isSubmitting = false;
        } else {
          // Если отправка не удалась, сбрасываем флаг
          isSubmitting = false;
        }
      }, 1000);
    }, false);

    // Обработка успешной отправки формы
    document.addEventListener('wpcf7mailsent', function(event) {
      if (event.detail && event.detail.contactFormId) {
        isSubmitting = false;
        clearFormCache();
        showSuccessMessage();
      }
    }, false);

    // Обработка ошибки отправки формы
    document.addEventListener('wpcf7mailfailed', function(event) {
      isSubmitting = false;
    }, false);
  }

  /**
   * Сохранение данных перед уходом со страницы
   */
  window.addEventListener('beforeunload', function() {
    saveFormData();
  });

  // ============================================
  // ИНИЦИАЛИЗАЦИЯ
  // ============================================

  // Скрываем сообщение об успехе по умолчанию
  if (stepFormSuccess) {
    stepFormSuccess.classList.remove('step-form-success--visible');
  }

  // Скрываем все описания кроме первого
  stepFormDescriptions.forEach(function(description) {
    const descStep = parseInt(description.getAttribute('data-step'));
    if (descStep !== 1) {
      description.style.display = 'none';
    }
  });

  // Обновляем видимость кнопок
  updateButtons();

  // Восстанавливаем данные из кэша (с задержкой для инициализации CF7)
  setTimeout(function() {
    restoreFormData();
  }, 100);

  // Инициализируем валидацию латиницы (с задержкой для инициализации CF7)
  setTimeout(function() {
    initLatinInputValidation();
  }, 200);
});


// 560px Tabs select
document.addEventListener("DOMContentLoaded", function(){

  const tabs = document.querySelector('.form-page__header-tabs');
  if(!tabs) return;

  const items = tabs.querySelectorAll('.form-page__header-tabs-item');

  tabs.addEventListener('click', function(e){

    if(window.innerWidth > 560) return;

    if(!tabs.classList.contains('open')){
      e.preventDefault();
      tabs.classList.add('open');
      return;
    }

    if(e.target.classList.contains('form-page__header-tabs-item')){
      items.forEach(el => el.classList.remove('item--active'));
      e.target.classList.add('item--active');

      tabs.classList.remove('open');
    }
  });

  document.addEventListener('click', function(e){
    if(window.innerWidth > 560) return;

    if(!tabs.contains(e.target)){
      tabs.classList.remove('open');
    }
  });
});
